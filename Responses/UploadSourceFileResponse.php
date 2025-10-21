<?php

namespace Responses;

class UploadSourceFileTargetId
{
    /** @var string */
    public $targetName;
    /** @var int */
    public $submissionId;
    /** @var string */
    public $targetLanguage;
    /** @var int */
    public $targetId;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->targetName = $data['targetName'] ?? '';
        $obj->submissionId = $data['submissionId'] ?? 0;
        $obj->targetLanguage = $data['targetLanguage'] ?? '';
        $obj->targetId = $data['targetId'] ?? 0;
        return $obj;
    }
}

class UploadSourceFileDocumentId
{
    /** @var string */
    public $name;
    /** @var UploadSourceFileTargetId[] */
    public $targetIds = [];
    /** @var int */
    public $documentId;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->documentId = $data['documentId'] ?? 0;
        $obj->targetIds = [];
        if (!empty($data['targetIds']) && is_array($data['targetIds'])) {
            foreach ($data['targetIds'] as $t) {
                $obj->targetIds[] = UploadSourceFileTargetId::fromArray($t);
            }
        }
        return $obj;
    }
}

class UploadSourceFileResponse
{
    /** @var string */
    public $processId;
    /** @var int */
    public $submissionId;
    /** @var UploadSourceFileDocumentId[] */
    public $documentIds = [];

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);

        $obj = new self();
        $obj->processId = $data['processId'] ?? '';
        $obj->submissionId = $data['submissionId'] ?? 0;
        $obj->documentIds = [];
        if (!empty($data['documentIds']) && is_array($data['documentIds'])) {
            foreach ($data['documentIds'] as $d) {
                $obj->documentIds[] = UploadSourceFileDocumentId::fromArray($d);
            }
        }
        return $obj;
    }
}