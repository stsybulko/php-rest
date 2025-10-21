<?php

namespace Model;

class CustomAttribute
{
    /** @var string */
    public $name;

    /** @var string */
    public $type;

    /** @var string[] */
    public $values = [];

    /** @var bool */
    public $mandatory;

    /** @var string */
    public $description;

    public static function fromArray($data): self
    {
        $instance = new self();
        $instance->name = $data['name'] ?? '';
        $instance->type = $data['type'] ?? '';
        $instance->values = $data['values'] ?? [];
        $instance->mandatory = $data['mandatory'] ?? false;
        $instance->description = $data['description'] ?? '';
        return $instance;
    }
}