<?php

namespace Model;

class SubmissionBatchInfo
{
    /** @var string */
    public $name;
    /** @var int */
    public $batchId;
    /** @var SubmissionTarget[] */
    public $targets = [];
    /** @var int */
    public $wordCount;
    /** @var string */
    public $targetFormat;
    /** @var SubmissionPhaseInfo[] */
    public $phaseInfos = [];
    /** @var int */
    public $workflowId;
    /** @var SubmissionTargetLanguageInfo[] */
    public $targetLanguageInfos = [];
    /** @var string */
    public $workflowName;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->batchId = $data['batchId'] ?? 0;

        $obj->targets = [];
        if (!empty($data['targets']) && is_array($data['targets'])) {
            foreach ($data['targets'] as $t) {
                $obj->targets[] = SubmissionTarget::fromArray($t);
            }
        }

        $obj->wordCount = $data['wordCount'] ?? 0;
        $obj->targetFormat = $data['targetFormat'] ?? '';
        $obj->phaseInfos = [];
        if (!empty($data['phaseInfos']) && is_array($data['phaseInfos'])) {
            foreach ($data['phaseInfos'] as $pi) {
                $obj->phaseInfos[] = SubmissionPhaseInfo::fromArray($pi);
            }
        }
        $obj->workflowId = $data['workflowId'] ?? 0;
        $obj->targetLanguageInfos = [];
        if (!empty($data['targetLanguageInfos']) && is_array($data['targetLanguageInfos'])) {
            foreach ($data['targetLanguageInfos'] as $tli) {
                $obj->targetLanguageInfos[] = SubmissionTargetLanguageInfo::fromArray($tli);
            }
        }
        $obj->workflowName = $data['workflowName'] ?? '';

        return $obj;
    }
}