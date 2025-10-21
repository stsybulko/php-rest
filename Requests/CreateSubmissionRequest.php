<?php

namespace Requests;

class CreateSubmissionRequest
{
    /** @var string */
    public $name; // Required, max 255, restricted chars replaced with _

    /** @var int */
    public $dueDate; // Required, unix ms

    /** @var int */
    public $projectId; // Required

    /** @var string */
    public $sourceLanguage; // Required

    /** @var string|null */
    public $instructions; // Optional, max 1MB

    /** @var string|null */
    public $background; // Optional, max 1MB

    /** @var BatchInfo[] */
    public $batchInfos = []; // Required, at least 1

    /** @var string */
    public $claimScope; // Required: LANGUAGE|BATCH|FILE

    /** @var string|null */
    public $clientIdentifier; // Optional, max 255

    /** @var int[]|null */
    public $owners; // Optional

    /** @var int|null */
    public $mslaLevelId; // Optional

    /** @var bool|null */
    public $requestQuote; // Optional

    /** @var array|null */
    public $metadata; // Optional, [key=>value], key max 255, value max 2000, key no '/'

    /** @var array|null */
    public $customAttributes; // Optional, [name=>value], name a-zA-Z0-9_- max 255, value max 255

    /** @var int|null */
    public $paClientId; // Optional (internal)

    /** @var string|null */
    public $paJobNumber; // Optional (internal)

    /** @var TechTracking|null */
    public $techTracking; // Optional, see tech tracking docs

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'dueDate' => $this->dueDate,
            'projectId' => $this->projectId,
            'sourceLanguage' => $this->sourceLanguage,
            'batchInfos' => array_map(fn($b) => $b->toArray(), $this->batchInfos),
            'claimScope' => $this->claimScope,
        ];
        if ($this->instructions !== null) $data['instructions'] = $this->instructions;
        if ($this->background !== null) $data['background'] = $this->background;
        if ($this->clientIdentifier !== null) $data['clientIdentifier'] = $this->clientIdentifier;
        if ($this->owners !== null) $data['owners'] = implode(',', $this->owners);
        if ($this->mslaLevelId !== null) $data['mslaLevelId'] = $this->mslaLevelId;
        if ($this->requestQuote !== null) $data['requestQuote'] = $this->requestQuote;
        if ($this->metadata !== null) $data['metadata'] = $this->metadata;
        if ($this->customAttributes !== null) $data['customAttributes'] = $this->customAttributes;
        if ($this->paClientId !== null) $data['paClientId'] = $this->paClientId;
        if ($this->paJobNumber !== null) $data['paJobNumber'] = $this->paJobNumber;
        if ($this->techTracking !== null) $data['techTracking'] = $this->techTracking;
        return $data;
    }
}