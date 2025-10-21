<?php

namespace Model;

class SubmissionDueDateInfo
{
    /** @var bool */
    public $completed;
    /** @var string */
    public $phaseName;
    /** @var int */
    public $dueDate;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->completed = $data['completed'] ?? false;
        $obj->phaseName = $data['phaseName'] ?? '';
        $obj->dueDate = $data['dueDate'] ?? 0;
        return $obj;
    }
}