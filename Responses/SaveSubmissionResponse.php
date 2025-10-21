<?php

namespace Responses;

class SaveSubmissionResponse
{
    /** @var string[] */
    public $messages = [];

    /** @var int[] */
    public $startedSubmissionIds = [];

    /** @var int[] */
    public $linkedSubmissionIds = [];

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        $obj = new self();
        $obj->messages = $data['messages'] ?? [];
        $obj->startedSubmissionIds = $data['startedSubmissionIds'] ?? [];
        $obj->linkedSubmissionIds = $data['linkedSubmissionIds'] ?? [];
        return $obj;
    }
}