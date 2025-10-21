<?php

namespace Model;

class WorkflowLinkedWorkflow
{
    /** @var string */
    public $name;
    /** @var int */
    public $id;
    /** @var string|null */
    public $description;

    public static function fromArray($data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->id = $data['id'] ?? 0;
        $obj->description = $data['description'] ?? null;
        return $obj;
    }
}
