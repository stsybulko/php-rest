<?php

namespace Model;

class SubmissionTranslatableName
{
    /** @var string */
    public $phaseName;
    /** @var string */
    public $targetFileName;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->phaseName = $data['phaseName'] ?? '';
        $obj->targetFileName = $data['targetFileName'] ?? '';
        return $obj;
    }
}