<?php

namespace Responses;

use Model\FileFormatProfile;

class GetProjectFileFormatsResponse
{
    /** @var FileFormatProfile[] */
    public $fileFormatProfiles = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $ffp) {
                $instance->fileFormatProfiles[] = FileFormatProfile::fromArray($ffp);
            }
        }

        return $instance->fileFormatProfiles;
    }
}