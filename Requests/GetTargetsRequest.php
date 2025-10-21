<?php

namespace Requests;

class GetTargetsRequest
{
    public $submissionIds;
    public $documentIds;
    public $projectIds;
    /** @var string : PROCESSED, CANCELLED*/
    public $targetStatus;
    public $pageSize;
    public $pageNumber;

    public function __construct(
        string $targetStatus,
        ?array $submissionIds = null,
        ?array $documentIds = null,
        ?array $projectIds = null,
        ?int $pageSize = null,
        ?int $pageNumber = null
    ) {
        $this->submissionIds = $submissionIds;
        $this->documentIds = $documentIds;
        $this->projectIds = $projectIds;
        $this->targetStatus = $targetStatus;
        $this->pageSize = $pageSize;
        $this->pageNumber = $pageNumber;
    }

    public function toArray(): array
    {
        $data = ['targetStatus' => $this->targetStatus];
        if ($this->submissionIds) $data['submissionIds'] = implode(',', $this->submissionIds);
        if ($this->documentIds) $data['documentIds'] = implode(',', $this->documentIds);
        if ($this->projectIds) $data['projectIds'] = implode(',', $this->projectIds);
        if ($this->pageSize !== null) $data['pageSize'] = $this->pageSize;
        if ($this->pageNumber !== null) $data['pageNumber'] = $this->pageNumber;
        return $data;
    }
}