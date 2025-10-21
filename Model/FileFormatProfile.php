<?php

namespace Model;

class FileFormatProfile
{
    /** @var string */
    public $name;

    /** @var bool */
    public $default;

    /** @var bool */
    public $enabled;

    /** @var string[] */
    public $mimeTypes = [];

    /** @var bool */
    public $nonParsable;

    /** @var string */
    public $targetFormat;

    /** @var int */
    public $fileFormatId;

    /** @var int */
    public $dateUpdated;

    /** @var int */
    public $defaultWorkflowDefinitionId;

    /** @var string */
    public $defaultWorkflowDefinitionName;

    public static function fromArray($data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->default = $data['default'] ?? false;
        $obj->enabled = $data['enabled'] ?? false;
        $obj->mimeTypes = $data['mimeTypes'] ?? [];
        $obj->nonParsable = $data['nonParsable'] ?? false;
        $obj->targetFormat = $data['targetFormat'] ?? '';
        $obj->fileFormatId = $data['fileFormatId'] ?? 0;
        $obj->dateUpdated = $data['dateUpdated'] ?? 0;
        $obj->defaultWorkflowDefinitionId = $data['defaultWorkflowDefinitionId'] ?? 0;
        $obj->defaultWorkflowDefinitionName = $data['defaultWorkflowDefinitionName'] ?? '';
        return $obj;
    }
}
