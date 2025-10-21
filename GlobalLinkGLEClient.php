<?php

use Requests\LoginRequest;
use Requests\ListProjectsRequest;
use Requests\GetSubmissionsRequest;
use Requests\CreateSubmissionRequest;
use Requests\UploadSourceFileRequest;
use Requests\SaveSubmissionRequest;
use Requests\UploadReferenceFileRequest;
use Requests\GetTargetsRequest;
use Requests\CancelSubmissionRequest;
use Responses\GetTargetsResponse;
use Responses\SaveSubmissionResponse;
use Responses\ListProjectsResponse;
use Responses\LoginResponse;
use Responses\InstanceInfoResponse;
use Responses\GetProjectFileFormatsResponse;
use Responses\GetProjectWorkflowsResponse;
use Responses\GetProjectCustomAttributesResponse;
use Responses\GetProjectOrgUsersResponse;
use Responses\GetProjectLanguageDirectionsResponse;
use Responses\GetSubmissionsResponse;
use Responses\CreateSubmissionResponse;
use Responses\UploadSourceFileResponse;
use Responses\UploadReferenceFileResponse;
use Responses\ConfirmTargetDeliveredResponse;
use Model\SubmissionInfo;
use Model\ProjectInfo;
use Model\TechTracking;

class GlobalLinkGLEClient
{
    private $baseUrl;
    private $username;
    private $password;
    private $headers;

    public function __construct($baseUrl, $username, $password, $oauthWsClient, $oauthWsPassword)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->username = $username;
        $this->password = $password;

        $basicAuth = base64_encode($oauthWsClient . ':' . $oauthWsPassword);

        $request = new LoginRequest($username, $password);
        $loginResponse = $this->login($request, $basicAuth);
        
        $this->headers = [
            'Accept: application/json',
            'Authorization: Bearer ' . $loginResponse->access_token,
        ];
    }


    /**
     * Main request method for all API calls.
     * Supports JSON and multipart (file upload) requests.
     *
     * @param string $method HTTP method (GET, POST, etc)
     * @param string $uri URI path (should begin with /)
     * @param array $options E.g. ['json' => [...]] or ['multipart' => [...]]
     * @return array ['body' => string, 'status' => int, 'headers' => array]
     * @throws Exception on HTTP error
     */
    public function request(string $method, string $uri, array $options = [], $headers = null): array
    {
        $url = $this->baseUrl . $uri;
        $headers = $headers ?? $this->headers;

        // Support for query string in GET/DELETE etc.
        if (isset($options['query']) && is_array($options['query'])) {
            $qs = http_build_query($options['query']);
            $url .= (strpos($url, '?') === false ? '?' : '&') . $qs;
        }

        $content = null;
        $contextOptions = ['http' => [
            'method' => strtoupper($method),
            'ignore_errors' => true,
            'header' => [],
        ]];

        // JSON body (for POST/PUT)
        if (isset($options['json'])) {
            $content = json_encode($options['json']);
            array_push($headers, 'Content-Type: application/json');
            $contextOptions['http']['content'] = $content;
        }

        // Multipart (file upload)
        if (isset($options['multipart'])) {
            $boundary = '----ApiClientBoundary' . md5(uniqid());
            array_push($headers, "Content-Type: multipart/form-data; boundary=$boundary; charset=UTF-8");
            $content = $this->buildMultipartBody($options['multipart'], $boundary);
            $contextOptions['http']['content'] = $content;
        }

        // x-www-form-urlencoded
        if (isset($options['form_params'])) {
            $content = http_build_query($options['form_params']);
            array_push($headers, 'Content-Type: application/x-www-form-urlencoded');
            $contextOptions['http']['content'] = $content;
        }

        $contextOptions['http']['header'] = implode("\r\n", $headers);

        if (isset($contextOptions['http']['content'])) {
            echo "--- HTTP Body ---\n";
            echo $contextOptions['http']['content'];
        }

        // Stream context
        $context = stream_context_create($contextOptions);

        // Perform request
        $fp = fopen($url, 'rb', false, $context);
        $body = stream_get_contents($fp);
        if (!$fp) {
            throw new \Exception("Unable to connect to $url");
        }
        
        $meta = stream_get_meta_data($fp);
        fclose($fp);

        // Parse status
        $status = 0;
        $responseHeaders = [];
        if (isset($meta['wrapper_data']) && is_array($meta['wrapper_data'])) {
            foreach ($meta['wrapper_data'] as $header) {
                if (preg_match('#^HTTP/\d+\.\d+ (\d+)#', $header, $matches)) {
                    $status = (int)$matches[1];
                } elseif (strpos($header, ':') !== false) {
                    [$k, $v] = explode(':', $header, 2);
                    $responseHeaders[trim($k)][] = trim($v);
                }
            }
        }

        if ($status > 399) {
            $data = json_decode($body, true);
            throw new \Exception('API error: '.$status.':' . $body);
        }

        return [
            'body' => $body,
            'status' => $status,
            'headers' => $responseHeaders,
        ];
    }

     /**
     * Build a multipart/form-data body (for file uploads).
     * Expects each part as ['name' => ..., 'contents' => ..., 'filename' => ... (optional)]
     */
    private function buildMultipartBody(array $parts, string $boundary): string
    {
        $body = '';
        foreach ($parts as $part) {
            $body .= "--$boundary\r\n";
            $disposition = "Content-Disposition: form-data; name=\"{$part['name']}\"";
            if (isset($part['filename'])) {
                $disposition .= "; filename=\"" . addslashes($part['filename']) . "\"";
            }
            $body .= $disposition . "\r\n";
            if (isset($part['filename'])) {
                $ext = strtolower(pathinfo($part['filename'], PATHINFO_EXTENSION));
                $mime = $this->mimeTypeFromExtension($ext);
                $body .= "Content-Type: $mime\r\n";
            }
            // This is the critical fix: TWO line breaks after headers, before value!
            $body .= "\r\n";
            if (is_resource($part['contents'])) {
                $body .= stream_get_contents($part['contents']);
                rewind($part['contents']);
            } else {
                $body .= (string)$part['contents'];
            }
            $body .= "\r\n"; // End each part with a line break
        }
        $body .= "--$boundary--\r\n";
        return $body;
    }
    /**
     * Very basic mime type map for common extensions.
     */
    private function mimeTypeFromExtension($ext)
    {
        static $map = [
            'txt' => 'text/plain', 'csv' => 'text/csv', 'json' => 'application/json', 'xml' => 'application/xml',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif',
            'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'zip' => 'application/zip', 'tar' => 'application/x-tar',
        ];
        return $map[$ext] ?? 'application/octet-stream';
    }

    /**
     * Login and get access token
     * @param LoginRequest $request
     * @return LoginResponse
     */
    private function login(LoginRequest $request, string $basicAuth): LoginResponse
    {
        $headers = [
            'Authorization: Basic ' . $basicAuth,
            'Content-Type: application/x-www-form-urlencoded'
        ];
        

        $result = $this->request_curl(
            'POST',
            '/oauth/token', // Change if the token endpoint is different
            http_build_query($request->toFormUrlEncoded()),
            [],
            $headers
        );
        return LoginResponse::fromJson($result['body']);
    }

    /**
     * Get project by ID
     * @param string $projectId
     * @return ProjectInfo
     */
    public function getProject(string $projectId): ProjectInfo
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/$projectId"
        );

        return ProjectInfo::fromJson($result['body']);;
    }

    /**
     * List all projects
     */
    public function getProjects(ListProjectsRequest $request = null): array
    {
        $queryParams = [];
        if ($request !== null) {
            $queryParams = $request->toQueryParams();
        }
        $result = $this->request(
            'GET',
            '/rest/v0/projects',
            ['query' => $queryParams]
        );

        return ListProjectsResponse::fromJson($result['body']);
    }

    /**
     * Get instance information (version, limits, etc.)
     * @return InstanceInfoResponse
     */
    public function getInstanceInfo(): InstanceInfoResponse
    {
        $result = $this->request(
            'GET',
            '/rest/v0/instanceInfo'
        );
        return InstanceInfoResponse::fromJson($result['body']);
    }

    /**
     * Get file formats for a project
     * @param int $projectId
     * @return GetProjectFileFormatsResponse
     */
    public function getProjectFileFormats(int $projectId): array
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/{$projectId}/fileformats"
        );
        return GetProjectFileFormatsResponse::fromJson($result['body']);
    }

     /**
     * Get workflows for a project
     * @param int $projectId
     * @return GetProjectWorkflowsResponse
     */
    public function getProjectWorkflows(int $projectId): array
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/{$projectId}/workflows"
        );
        return GetProjectWorkflowsResponse::fromJson($result['body']);
    }

    /**
     * Get custom attributes for a project
     * @param int $projectId
     * @return GetProjectCustomAttributesResponse
     */
    public function getProjectCustomAttributes(int $projectId): array
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/{$projectId}/customattributes"
        );
        return GetProjectCustomAttributesResponse::fromJson($result['body']);
    }

    /**
     * Get organization users for a project
     * @param int $projectId
     * @return ProjectOrgUser[]
     */
    public function getProjectOrgUsers(int $projectId): array
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/{$projectId}/users/org"
        );
        return GetProjectOrgUsersResponse::fromJson($result['body']);
    }

    /**
     * Get language directions for a project
     * @param int $projectId
     * @return ProjectLanguageDirection[]
     */
    public function getProjectLanguageDirections(int $projectId): array
    {
        $result = $this->request(
            'GET',
            "/rest/v0/projects/{$projectId}/languagedirections"
        );
        return GetProjectLanguageDirectionsResponse::fromJson($result['body']);
    }

    /**
     * Get a submission by ID
     * @param int $submissionId
     * @return SubmissionInfo
     */
    public function getSubmission(int $submissionId): SubmissionInfo
    {
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}"
        );
        return SubmissionInfo::fromJson($result['body']);
    }

    /**
     * Get submissions (v0)
     * @param GetSubmissionsRequest $request
     * @return GetSubmissionsResponse
     */
    public function getSubmissions(GetSubmissionsRequest $request = null): array
    {
        $queryParams = [];
        if ($request !== null) {
            $queryParams = $request->toQueryParams();
        }
        $result = $this->request(
            'GET',
            '/rest/v0/submissions',
            ['query' => $queryParams]
        );
        return GetSubmissionsResponse::fromJson($result['body']);
    }

    /**
     * Create a new submission
     * @param CreateSubmissionRequest $request
     * @return CreateSubmissionResponse
     */
    public function createSubmission(CreateSubmissionRequest $request): CreateSubmissionResponse
    {
        $result = $this->request(
            'POST',
            '/rest/v0/submissions/create',
            ['json' => $request->toArray()]
        );
        return CreateSubmissionResponse::fromJson($result['body']);
    }

    /**
     * Upload a source file to a submission.
     * @param int $submissionId
     * @param UploadSourceFileRequest $request
     * @return UploadSourceFileResponse
     */
    public function uploadSubmissionSourceFile(int $submissionId, UploadSourceFileRequest $request): UploadSourceFileResponse
    {
        $result = $this->request(
            'POST',
            "/rest/v0/submissions/{$submissionId}/upload/source",
            ['multipart' => $request->toMultipart()]
        );
        return UploadSourceFileResponse::fromJson($result['body']);
    }
    
    /**
     * Save a submission.
     * @param int $submissionId
     * @param SaveSubmissionRequest|null $request
     * @return SaveSubmissionResponse
     */
    public function saveSubmission(int $submissionId, ?SaveSubmissionRequest $request = null): SaveSubmissionResponse
    {
        $options = [];
        if ($request !== null) {
            $options = $request->toArray();
        }
        $result = $this->request(
            'POST',
            "/rest/v0/submissions/{$submissionId}/save",
            ['query' => $options]
        );
        return SaveSubmissionResponse::fromJson($result['body']);
    }

    /**
     * Patch a submission by updating a single property.
     *
     * @param int $submissionId
     * @param string $op "replace"
     * @param string $path allowed: /name, /instructions, /background, /owners, /dueDate, /mslaLevelId, /paClientId
     * @param mixed $value see allowed types in API spec
     * @return SubmissionInfo
     */
    public function patchSubmission(int $submissionId, string $op, string $path, $value): SubmissionInfo
    {
        $body = [
            'op' => $op,
            'path' => $path,
            'value' => $value
        ];

        $result = $this->request(
            'PATCH',
            "/rest/v0/submissions/{$submissionId}",
            ['json' => $body]
        );
        return SubmissionInfo::fromJson($result['body']);
    }

    /**
     * Upload a reference file to a submission.
     *
     * @param int $submissionId
     * @param UploadReferenceFileRequest $request
     * @return array
     * @throws \Exception
     */
    public function uploadSubmissionReferenceFile(int $submissionId, UploadReferenceFileRequest $request): UploadReferenceFileResponse
    {
        $result = $this->request(
            'POST',
            "/rest/v0/submissions/{$submissionId}/upload/reference",
            ['multipart' => $request->toMultipart()]
        );
        return UploadReferenceFileResponse::fromJson($result['body']);
    }

    /**
     * Set technology tracking info for a submission.
     *
     * @param int $submissionId
     * @param PutTechTrackingRequest $request
     * @return bool True if successful
     * @throws \Exception
     */
    public function putSubmissionTechTracking(int $submissionId, TechTracking $request): SubmissionInfo
    {
        $result = $this->request(
            'PUT',
            "/rest/v0/submissions/{$submissionId}/techtracking",
            ['json' => $request->toArray()]
        );
        // Assume success if status < 400, adapt as needed for your API's response
        return SubmissionInfo::fromJson($result['body']);
    }

    /**
     * Get targets with specified filters.
     *
     * @param GetTargetsRequest $request
     * @return GetTargetsResponse[]
     * @throws \Exception
     */
    public function getTargets(GetTargetsRequest $request): array
    {
        $result = $this->request(
            'GET',
            '/rest/v0/targets',
            ['query' => $request->toArray()]
        );
        return GetTargetsResponse::fromJson($result['body']);
    }

    /**
     * Download deliverable for a specific submission target.
     *
     * @param int $submissionId
     * @param int $targetId
     * @return file contents
     * @throws \Exception
     */
    public function downloadTargetDeliverable(int $submissionId, int $targetId)
    {
        // If you want the raw file bytes, do NOT decode the body
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}/targets/{$targetId}/download/deliverable"
        );
        return $result['body'];
    }

    /**
     * Download all deliverables for a submission (optionally with manifest).
     *
     * @param int $submissionId
     * @param bool $downloadAllDeliverables Must be true to download all deliverables
     * @param bool|null $includeManifest Optional, include manifest file in the zip
     * @return file contents
     * @throws \Exception
     */
    public function downloadSubmissionDeliverables(int $submissionId, bool $downloadAllDeliverables = true, ?bool $includeManifest = null)
    {
        $query = ['downloadAllDeliverables' => $downloadAllDeliverables ? 'true' : 'false'];
        if ($includeManifest !== null) {
            $query['includeManifest'] = $includeManifest ? 'true' : 'false';
        }
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}/download",
            ['query' => $query]
        );
        return $result['body'];
    }

    /**
     * Download only deliverable files for a submission (optionally with manifest).
     *
     * @param int $submissionId
     * @param bool $downloadOnlyDeliverables Must be true to download only deliverables
     * @param bool|null $includeManifest Optional, include manifest file in the zip
     * @return file contents
     * @throws \Exception
     */
    public function downloadSubmissionOnlyDeliverables(int $submissionId, bool $downloadOnlyDeliverables = true, ?bool $includeManifest = null)
    {
        $query = ['downloadOnlyDeliverables' => $downloadOnlyDeliverables ? 'true' : 'false'];
        if ($includeManifest !== null) {
            $query['includeManifest'] = $includeManifest ? 'true' : 'false';
        }
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}/download",
            ['query' => $query]
        );
        return $result['body'];
    }

    /**
     * Download deliverables for specified target languages in a submission (optionally with manifest).
     *
     * @param int $submissionId
     * @param array $deliverableLanguages List of target language codes to download (e.g. ['zh-CN', 'fr-FR'])
     * @param bool|null $includeManifest Optional, include manifest file in the zip
     * @return file contents
     * @throws \Exception
     */
    public function downloadSubmissionDeliverablesByLanguages(int $submissionId, array $deliverableLanguages, ?bool $includeManifest = null)
    {
        $query = [
            'deliverableLanguages' => implode(',', $deliverableLanguages)
        ];
        if ($includeManifest !== null) {
            $query['includeManifest'] = $includeManifest ? 'true' : 'false';
        }
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}/download",
            ['query' => $query]
        );
        return $result['body'];
    }

    /**
     * Download deliverables for specified target IDs in a submission (optionally with manifest).
     *
     * @param int $submissionId
     * @param array $deliverableTargetIds List of target IDs to download (e.g. [484253, 484254])
     * @param bool|null $includeManifest Optional, include manifest file in the zip
     * @return file contents
     * @throws \Exception
     */
    public function downloadSubmissionDeliverablesByTargetIds(int $submissionId, array $deliverableTargetIds, ?bool $includeManifest = null)
    {
        $query = [
            'deliverableTargetIds' => implode(',', $deliverableTargetIds)
        ];
        if ($includeManifest !== null) {
            $query['includeManifest'] = $includeManifest ? 'true' : 'false';
        }
        $result = $this->request(
            'GET',
            "/rest/v0/submissions/{$submissionId}/download",
            ['query' => $query]
        );
        return $result['body'];
    }

    /**
     * Confirm delivery of targets for a submission.
     *
     * @param int $submissionId
     * @param array $targetIds
     * @return ConfirmTargetDeliveredResponse
     * @throws \Exception
     */
    public function confirmTargetDelivery(int $submissionId, array $targetIds): ConfirmTargetDeliveredResponse
    {
        $result = $this->request(
            'POST',
            "/rest/v0/submissions/{$submissionId}/targets/delivered",
            ['json' => ['targetIds' => $targetIds]]
        );
        return ConfirmTargetDeliveredResponse::fromArray(json_decode($result['body'], true));
    }

    /**
     * Cancel a submission by target IDs or document IDs.
     *
     * @param int $submissionId
     * @param CancelSubmissionRequest $request
     * @return bool True on success (HTTP 200), false otherwise.
     * @throws \Exception
     */
    public function cancelSubmission(int $submissionId, CancelSubmissionRequest $request): array
    {
        $result = $this->request(
            'POST',
            "/rest/v0/submissions/cancel/{$submissionId}",
            ['json' => $request->toArray()]
        );
        return isset($result['status']) && $result['status'] === 200;
    }

}

?>