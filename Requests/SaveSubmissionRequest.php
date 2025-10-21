<?php

namespace Requests;

class SaveSubmissionRequest
{
    /** @var bool|null */
    public $autoStart;

    public function toArray(): array
    {
        $data = [];
        if ($this->autoStart !== null) {
            $data['autoStart'] = $this->autoStart;
        }
        return $data;
    }
}