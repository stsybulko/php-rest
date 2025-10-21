<?php

namespace Responses;

class ConfirmTargetDeliveredResponse
{
    /** @var int[] */
    public $successfullyDeliveredTargets = [];
    /** @var int[] */
    public $failedToDeliverTargets = [];

    public static function fromArray(array $data): self
    {
        $obj = new self();
        $obj->successfullyDeliveredTargets = $data['successfullyDeliveredTargets'] ?? [];
        $obj->failedToDeliverTargets = $data['failedToDeliverTargets'] ?? [];
        return $obj;
    }
}