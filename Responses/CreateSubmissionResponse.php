<?php

namespace Responses;

class CreateSubmissionResponse
{
    /** @var int */
    public $submissionId;

    /** @var array */
    public $messages = [];

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);

        $obj = new self();
        $obj->submissionId = $data['submissionId'] ?? 0;
        $obj->messages = $data['messages'] ?? [];
        return $obj;
    }
}