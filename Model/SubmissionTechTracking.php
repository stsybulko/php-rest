<?php

namespace Model;

class SubmissionTechTracking
{
    /** @var string|null */
    public $adaptorName;
    /** @var string|null */
    public $adaptorVersion;
    /** @var string|null */
    public $clientVersion;
    /** @var string|null */
    public $technologyProduct;

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->adaptorName = $data['adaptorName'] ?? null;
        $obj->adaptorVersion = $data['adaptorVersion'] ?? null;
        $obj->clientVersion = $data['clientVersion'] ?? null;
        $obj->technologyProduct = $data['technologyProduct'] ?? null;
        return $obj;
    }
}