<?php

namespace Model;

class WorkflowDefinition
{
    /** @var string */
    public $name;
    /** @var int */
    public $id;
    /** @var bool */
    public $default;
    /** @var WorkflowLinkedWorkflow[] */
    public $linkedWorkflows = [];
    /** @var string|null */
    public $description;

    public static function fromArray($data): self
    {
        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->id = $data['id'] ?? 0;
        $obj->default = $data['default'] ?? false;
        $obj->description = $data['description'] ?? null;
        $obj->linkedWorkflows = [];
        if (!empty($data['linkedWorkflows']) && is_array($data['linkedWorkflows'])) {
            foreach ($data['linkedWorkflows'] as $lw) {
                $obj->linkedWorkflows[] = WorkflowLinkedWorkflow::fromArray($lw);
            }
        }
        return $obj;
    }
}