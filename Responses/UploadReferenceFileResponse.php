<?php

namespace Responses;

class UploadReferenceFileResponse
{
    public $processId;
    public $submissionId;

    public static function fromJson($json)
    {
        $data = is_array($json) ? $json : json_decode($json, true);
        $obj = new self();
        $obj->processId = $data['processId'] ?? null;
        $obj->submissionId = $data['submissionId'] ?? null;
        return $obj;
    }
}