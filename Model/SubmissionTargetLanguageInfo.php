<?php

namespace Model;

class SubmissionTargetLanguageInfo
{
    /** @var string */
    public $operation;
    /** @var string */
    public $targetLanguageDisplayName;
    /** @var int */
    public $dueDate;
    /** @var string */
    public $targetLanguage;
    /** @var SubmissionDueDateInfo[] */
    public $dueDateInfos = [];

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->operation = $data['operation'] ?? '';
        $obj->targetLanguageDisplayName = $data['targetLanguageDisplayName'] ?? '';
        $obj->dueDate = $data['dueDate'] ?? 0;
        $obj->targetLanguage = $data['targetLanguage'] ?? '';
        $obj->dueDateInfos = [];
        if (!empty($data['dueDateInfos']) && is_array($data['dueDateInfos'])) {
            foreach ($data['dueDateInfos'] as $ddi) {
                $obj->dueDateInfos[] = SubmissionDueDateInfo::fromArray($ddi);
            }
        }
        return $obj;
    }
}