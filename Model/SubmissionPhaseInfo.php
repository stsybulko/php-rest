<?php

namespace Model;

class SubmissionPhaseInfo
{
    /** @var string */
    public $phaseName;
    /** @var string[] */
    public $availableEditors = [];
    /** @var bool */
    public $useProtectedPayload;
    /** @var bool */
    public $budgetable;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->phaseName = $data['phaseName'] ?? '';
        $obj->availableEditors = $data['availableEditors'] ?? [];
        $obj->useProtectedPayload = $data['useProtectedPayload'] ?? false;
        $obj->budgetable = $data['budgetable'] ?? false;
        return $obj;
    }
}