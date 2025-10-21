<?php

namespace Model;

class ProjectLanguageDirection
{
    /** @var bool */
    public $default;
    /** @var string */
    public $targetLanguageDisplayName;
    /** @var string */
    public $targetLanguage;
    /** @var string */
    public $sourceLanguage;
    /** @var string */
    public $sourceLanguageDisplayName;

    public static function fromArray($data): self
    {
        $obj = new self();
        $obj->default = $data['default'] ?? false;
        $obj->targetLanguageDisplayName = $data['targetLanguageDisplayName'] ?? '';
        $obj->targetLanguage = $data['targetLanguage'] ?? '';
        $obj->sourceLanguage = $data['sourceLanguage'] ?? '';
        $obj->sourceLanguageDisplayName = $data['sourceLanguageDisplayName'] ?? '';
        return $obj;
    }
}