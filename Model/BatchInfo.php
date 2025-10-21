<?php

namespace Model;

class BatchInfo
{
    /** @var string */
    public $name; // Required, max 64, '/' not allowed

    /** @var int|null */
    public $workflowId; // Optional

    /** @var string */
    public $targetFormat; // Required: TXLF|NON_PARSABLE

    /** @var CreateSubmissionTargetLanguageInfo[] */
    public $targetLanguageInfos = []; // Required

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'targetFormat' => $this->targetFormat,
            'targetLanguageInfos' => array_map(fn($tli) => $tli->toArray(), $this->targetLanguageInfos),
        ];
        if ($this->workflowId !== null) $data['workflowId'] = $this->workflowId;
        return $data;
    }
}