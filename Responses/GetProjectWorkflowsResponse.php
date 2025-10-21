<?php

namespace Responses;

use Model\WorkflowDefinition;

class GetProjectWorkflowsResponse
{
    /** @var WorkflowDefinition[] */
    public $workflows = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $workflow) {
                $instance->workflows[] = WorkflowDefinition::fromArray($workflow);
            }
        }

        return $instance->workflows;
    }
}