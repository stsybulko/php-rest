<?php

namespace Responses;

use Model\CustomAttribute;

class GetProjectCustomAttributesResponse
{
    /** @var CustomAttribute[] */
    public $customAttributes = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $attr) {
                $instance->customAttributes[] = CustomAttribute::fromArray($attr);
            }
        }

        return $instance->customAttributes;
    }
}