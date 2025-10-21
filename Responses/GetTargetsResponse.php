<?php

namespace Responses;

use Model\Target;

class GetTargetsResponse
{
    /** @var Target[] */
    public $targets = [];

    /**
     * @param string|array $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $arr = is_array($json) ? $json : json_decode($json, true);
        $instance = new self();
        foreach ($arr as $item) {
            $instance->targets[] = Target::fromArray($item);
        }
        return $instance->targets;
    }
}