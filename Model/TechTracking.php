<?php

namespace Model;

class TechTracking
{
    public $adaptorName;
    public $adaptorVersion;
    public $clientVersion;
    public $technologyProduct;

    public function __construct(string $adaptorName, string $adaptorVersion, string $clientVersion, string $technologyProduct)
    {
        if (strlen($adaptorName) > 50) {
            throw new \InvalidArgumentException("adaptorName max length is 50");
        }
        if (strlen($adaptorVersion) > 20) {
            throw new \InvalidArgumentException("adaptorVersion max length is 20");
        }
        if (strlen($clientVersion) > 20) {
            throw new \InvalidArgumentException("clientVersion max length is 20");
        }
        if (strlen($technologyProduct) > 20) {
            throw new \InvalidArgumentException("technologyProduct max length is 20");
        }
        $this->adaptorName = $adaptorName;
        $this->adaptorVersion = $adaptorVersion;
        $this->clientVersion = $clientVersion;
        $this->technologyProduct = $technologyProduct;
    }

    public function toArray()
    {
        return [
            'adaptorName' => $this->adaptorName,
            'adaptorVersion' => $this->adaptorVersion,
            'clientVersion' => $this->clientVersion,
            'technologyProduct' => $this->technologyProduct,
        ];
    }
}