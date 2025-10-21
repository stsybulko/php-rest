<?php

namespace Responses;

use Model\SubmissionInfo;

class GetSubmissionsResponse
{
    /** @var Submission[] */
    public $submissions = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);
        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $row) {
                $instance->submissions[] = SubmissionInfo::fromArray($row);
            }
        }
        return $instance->submissions;
    }
}