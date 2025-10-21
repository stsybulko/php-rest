<?php

namespace Responses;

use Model\Project;

class ListProjectsResponse
{
    /** @var ProjectInfo[] */
    public $projects = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();

        // If response wraps in "projects" key, use it; else assume the array itself.
        $projectsList = $data['projects'] ?? $data;
        if (is_array($projectsList)) {
            foreach ($projectsList as $projectData) {
                $instance->projects[] = Project::fromJson($projectData);
            }
        } else {
            $instance->projects[] = Project::fromJson($projectsList);
        }

        return $instance->projects;
    }
}
?>