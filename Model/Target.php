<?php

namespace Model;

class Target
{
    /** @var string : PROCESSED, CANCELLED*/
    public $status;
    /** @var int */
    public $targetId;
    /** @var int */
    public $submissionId;
    /** @var string */
    public $sourceLanguage;
    /** @var string */
    public $targetLanguage;
    /** @var int */
    public $jobId;
    /** @var int */
    public $documentId;
    /** @var string */
    public $fileFormatName;
    /** @var int */
    public $dueDate;
    /** @var string */
    public $documentName;
    /** @var int */
    public $dateCompleted;
    /** @var int */
    public $fileFormatId;
    /** @var string|null */
    public $currentPhase;
    /** @var array */
    public $translatableNames;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->status = $data['status'] ?? null;
        $obj->targetId = $data['targetId'] ?? null;
        $obj->submissionId = $data['submissionId'] ?? null;
        $obj->sourceLanguage = $data['sourceLanguage'] ?? null;
        $obj->targetLanguage = $data['targetLanguage'] ?? null;
        $obj->jobId = $data['jobId'] ?? null;
        $obj->documentId = $data['documentId'] ?? null;
        $obj->fileFormatName = $data['fileFormatName'] ?? null;
        $obj->dueDate = $data['dueDate'] ?? null;
        $obj->documentName = $data['documentName'] ?? null;
        $obj->dateCompleted = $data['dateCompleted'] ?? null;
        $obj->fileFormatId = $data['fileFormatId'] ?? null;
        $obj->currentPhase = $data['currentPhase'] ?? null;
        $obj->translatableNames = $data['translatableNames'] ?? [];
        return $obj;
    }
}