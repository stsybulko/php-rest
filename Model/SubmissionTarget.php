<?php

namespace Model;

class SubmissionTarget
{
    /** @var string */
    public $status;
    /** @var int */
    public $jobId;
    /** @var int */
    public $submissionId;
    /** @var int */
    public $targetId;
    /** @var string */
    public $documentName;
    /** @var int */
    public $dueDate;
    /** @var int */
    public $documentId;
    /** @var string */
    public $fileFormatName;
    /** @var string */
    public $sourceLanguage;
    /** @var string */
    public $targetLanguage;
    /** @var int|null */
    public $dateCompleted;
    /** @var int */
    public $fileFormatId;
    /** @var string */
    public $currentPhase;
    /** @var SubmissionTranslatableName[] */
    public $translatableNames = [];

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->status = $data['status'] ?? '';
        $obj->jobId = $data['jobId'] ?? 0;
        $obj->submissionId = $data['submissionId'] ?? 0;
        $obj->targetId = $data['targetId'] ?? 0;
        $obj->documentName = $data['documentName'] ?? '';
        $obj->dueDate = $data['dueDate'] ?? 0;
        $obj->documentId = $data['documentId'] ?? 0;
        $obj->fileFormatName = $data['fileFormatName'] ?? '';
        $obj->sourceLanguage = $data['sourceLanguage'] ?? '';
        $obj->targetLanguage = $data['targetLanguage'] ?? '';
        $obj->dateCompleted = $data['dateCompleted'] ?? null;
        $obj->fileFormatId = $data['fileFormatId'] ?? 0;
        $obj->currentPhase = $data['currentPhase'] ?? '';
        $obj->translatableNames = [];
        if (!empty($data['translatableNames']) && is_array($data['translatableNames'])) {
            foreach ($data['translatableNames'] as $tn) {
                $obj->translatableNames[] = SubmissionTranslatableName::fromArray($tn);
            }
        }
        return $obj;
    }
}