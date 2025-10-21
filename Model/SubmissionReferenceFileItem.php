<?php

namespace Model;

class SubmissionReferenceFileItem
{
    /** @var string */
    public $fileName;
    /** @var string */
    public $repositoryTicket;
    /** @var string|null */
    public $targetLanguageLocale;
    /** @var string|null */
    public $targetLanguageValue;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->fileName = $data['fileName'] ?? '';
        $obj->repositoryTicket = $data['repositoryTicket'] ?? '';
        $obj->targetLanguageLocale = $data['targetLanguageLocale'] ?? null;
        $obj->targetLanguageValue = $data['targetLanguageValue'] ?? null;
        return $obj;
    }
}