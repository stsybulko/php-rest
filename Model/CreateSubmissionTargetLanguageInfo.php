<?php

namespace Model;

class CreateSubmissionTargetLanguageInfo
{
    /** @var string */
    public $targetLanguage; // Required, ISO

    public function toArray(): array
    {
        return ['targetLanguage' => $this->targetLanguage];
    }
}