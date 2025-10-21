<?php

namespace Responses;

use Model\ProjectLanguageDirection;

class GetProjectLanguageDirectionsResponse
{
    /** @var ProjectLanguageDirection[] */
    public $languageDirections = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $direction) {
                $instance->languageDirections[] = ProjectLanguageDirection::fromArray($direction);
            }
        }

        return $instance->languageDirections;
    }
}