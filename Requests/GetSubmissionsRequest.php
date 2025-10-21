<?php

namespace Requests;

class GetSubmissionsRequest
{
    /** @var string|null */
    public $name;
    /** @var bool|null */
    public $getBatchInfos;
    /** @var bool|null */
    public $getCustomAttributes;
    /** @var string[]|null */
    public $submissionIds;
    /** @var string|null */
    public $projectName;
    /** @var string|null */
    public $paClientName;
    /** 
     * @var string[]|null $statuses Allowed values: CANCELLED, CREATING, PREFLIGHT, DELIVERED, IN_PROCESS, PROCESSED, PROCESSING, READY, WAITING 
     */
    public $statuses;
    /** @var string[]|null */
    public $quoteStatuses;
    /** @var bool|null */
    public $readyForQuoteReview;
    /** 
     * @var string[]|null $budgetStatuses Allowed values: ACCEPTED, PROVIDED, APPROVED, FINALIZED, PO_REQUESTED, PO_SENT, INVOICING_AVAILABLE, REQUESTED*/
    public $budgetStatuses;
    /** @var string[]|null */
    public $sourceLanguages;
    /** @var string[]|null */
    public $targetLanguages;
    /** @var int|null */
    public $dateCreatedFrom;
    /** @var int|null */
    public $dateCreatedTo;
    /** @var int|null */
    public $dueDateFrom;
    /** @var int|null */
    public $dueDateTo;
    /** @var string|null */
    public $orderBy;
    /** @var string|null */
    public $orderType;
    /** @var int|null */
    public $pageSize;
    /** @var int|null */
    public $pageNumber;

    public function toQueryParams(): array
    {
        $data = [];
        if ($this->name !== null) $data['name'] = $this->name;
        if ($this->getBatchInfos !== null) $data['getBatchInfos'] = $this->getBatchInfos;
        if ($this->getCustomAttributes !== null) $data['getCustomAttributes'] = $this->getCustomAttributes;
        if ($this->submissionIds !== null) $data['submissionIds'] = implode(',', $this->submissionIds);
        if ($this->projectName !== null) $data['projectName'] = $this->projectName;
        if ($this->paClientName !== null) $data['paClientName'] = $this->paClientName;
        if ($this->statuses !== null) $data['statuses'] = implode(',', $this->statuses);
        if ($this->quoteStatuses !== null) $data['quoteStatuses'] = implode(',', $this->quoteStatuses);
        if ($this->readyForQuoteReview !== null) $data['readyForQuoteReview'] = $this->readyForQuoteReview;
        if ($this->budgetStatuses !== null) $data['budgetStatuses'] = implode(',', $this->budgetStatuses);
        if ($this->sourceLanguages !== null) $data['sourceLanguages'] = implode(',', $this->sourceLanguages);
        if ($this->targetLanguages !== null) $data['targetLanguages'] = implode(',', $this->targetLanguages);
        if ($this->dateCreatedFrom !== null) $data['dateCreatedFrom'] = $this->dateCreatedFrom;
        if ($this->dateCreatedTo !== null) $data['dateCreatedTo'] = $this->dateCreatedTo;
        if ($this->dueDateFrom !== null) $data['dueDateFrom'] = $this->dueDateFrom;
        if ($this->dueDateTo !== null) $data['dueDateTo'] = $this->dueDateTo;
        if ($this->orderBy !== null) $data['orderBy'] = $this->orderBy;
        if ($this->orderType !== null) $data['orderType'] = $this->orderType;
        if ($this->pageSize !== null) $data['pageSize'] = $this->pageSize;
        if ($this->pageNumber !== null) $data['pageNumber'] = $this->pageNumber;
        return $data;
    }
}