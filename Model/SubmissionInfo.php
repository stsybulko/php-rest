<?php

namespace Model;

class SubmissionInfo
{
    /** @var string */
    public $name;
    /** @var string|null */
    public $description;
    /** @var string */
    public $status;
    /** @var bool */
    public $started;
    /** @var array */
    public $metadata;
    /** @var bool */
    public $template;
    /** @var string|null */
    public $quoteScope;
    /** @var bool */
    public $autoQuote;
    /** @var string */
    public $budgetStatus;
    /** @var bool */
    public $favorite;
    /** @var int */
    public $submissionId;
    /** @var int */
    public $dateCreated;
    /** @var int */
    public $dueDate;
    /** @var int */
    public $projectId;
    /** @var string */
    public $projectName;
    /** @var string */
    public $sourceLanguage;
    /** @var array|null */
    public $languageDirections;
    /** @var string[] */
    public $targetLanguages = [];
    /** @var string */
    public $claimScope;
    /** @var array */
    public $owners;
    /** @var int */
    public $fileCount;
    /** @var string|null */
    public $instructions;
    /** @var int|null */
    public $dateStarted;
    /** @var string|null */
    public $projectAClientName;
    /** @var int|null */
    public $dateArchived;
    /** @var int|null */
    public $dateCompleted;
    /** @var int|null */
    public $projectAClientId;
    /** @var mixed */
    public $pendingRequestQuote;
    /** @var SubmissionBatchInfo[] */
    public $batchInfos = [];
    /** @var SubmissionTechTracking|null */
    public $techTracking;
    /** @var string|null */
    public $background;
    /** @var int */
    public $originalDueDate;
    /** @var array */
    public $customAttributes;
    /** @var SubmissionReferenceFileItem[] */
    public $referenceFiles = [];
    /** @var string|null */
    public $projectAJobNumber;
    /** @var bool */
    public $quoteEnabled;
    /** @var SubmissionUserInfo[] */
    public $submitterInfos = [];
    /** @var int|null */
    public $dateQuoteRequested;
    /** @var int|null */
    public $dateCanceled;
    /** @var string|null */
    public $mslaLevel;
    /** @var array */
    public $collateralFiles;
    /** @var string|null */
    public $templateName;

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        return SubmissionInfo::fromArray($data);
        
    }

    public static function fromArray($data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->description = $data['description'] ?? null;
        $obj->status = $data['status'] ?? '';
        $obj->started = $data['started'] ?? false;
        $obj->metadata = $data['metadata'] ?? [];
        $obj->template = $data['template'] ?? false;
        $obj->quoteScope = $data['quoteScope'] ?? null;
        $obj->autoQuote = $data['autoQuote'] ?? false;
        $obj->budgetStatus = $data['budgetStatus'] ?? '';
        $obj->favorite = $data['favorite'] ?? false;
        $obj->submissionId = $data['submissionId'] ?? 0;
        $obj->dateCreated = $data['dateCreated'] ?? 0;
        $obj->dueDate = $data['dueDate'] ?? 0;
        $obj->projectId = $data['projectId'] ?? 0;
        $obj->projectName = $data['projectName'] ?? '';
        $obj->sourceLanguage = $data['sourceLanguage'] ?? '';
        $obj->languageDirections = $data['languageDirections'] ?? null;
        $obj->targetLanguages = $data['targetLanguages'] ?? [];
        $obj->claimScope = $data['claimScope'] ?? '';
        $obj->owners = $data['owners'] ?? [];
        $obj->fileCount = $data['fileCount'] ?? 0;
        $obj->instructions = $data['instructions'] ?? null;
        $obj->dateStarted = $data['dateStarted'] ?? null;
        $obj->projectAClientName = $data['projectAClientName'] ?? null;
        $obj->dateArchived = $data['dateArchived'] ?? null;
        $obj->dateCompleted = $data['dateCompleted'] ?? null;
        $obj->projectAClientId = $data['projectAClientId'] ?? null;
        $obj->pendingRequestQuote = $data['pendingRequestQuote'] ?? null;
        $obj->batchInfos = [];
        if (!empty($data['batchInfos']) && is_array($data['batchInfos'])) {
            foreach ($data['batchInfos'] as $bi) {
                $obj->batchInfos[] = SubmissionBatchInfo::fromArray($bi);
            }
        }
        $obj->techTracking = isset($data['techTracking']) && is_array($data['techTracking'])
            ? SubmissionTechTracking::fromArray($data['techTracking'])
            : null;
        $obj->background = $data['background'] ?? null;
        $obj->originalDueDate = $data['originalDueDate'] ?? 0;
        $obj->customAttributes = $data['customAttributes'] ?? [];
        $obj->referenceFiles = [];
        if (!empty($data['referenceFiles']) && is_array($data['referenceFiles'])) {
            foreach ($data['referenceFiles'] as $rf) {
                $obj->referenceFiles[] = SubmissionReferenceFileItem::fromArray($rf);
            }
        }
        $obj->projectAJobNumber = $data['projectAJobNumber'] ?? null;
        $obj->quoteEnabled = $data['quoteEnabled'] ?? false;
        $obj->submitterInfos = [];
        if (!empty($data['submitterInfos']) && is_array($data['submitterInfos'])) {
            foreach ($data['submitterInfos'] as $si) {
                $obj->submitterInfos[] = User::fromArray($si);
            }
        }
        $obj->dateQuoteRequested = $data['dateQuoteRequested'] ?? null;
        $obj->dateCanceled = $data['dateCanceled'] ?? null;
        $obj->mslaLevel = $data['mslaLevel'] ?? null;
        $obj->collateralFiles = $data['collateralFiles'] ?? [];
        $obj->templateName = $data['templateName'] ?? null;

        return $obj;
    }
}