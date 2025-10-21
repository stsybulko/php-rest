<?php

namespace Responses;

class InstanceInfoResponse
{
    /** @var string */
    public $version;

    /** @var int */
    public $maxUploadSize;

    /** @var int */
    public $maxDocumentsBeforeNewSubmission;

    /** @var int */
    public $restApiMaxClaimableItems;

    /** @var bool */
    public $tptMode;

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        $instance = new self();
        $instance->version = $data['version'] ?? '';
        $instance->maxUploadSize = $data['maxUploadSize'] ?? 0;
        $instance->maxDocumentsBeforeNewSubmission = $data['maxDocumentsBeforeNewSubmission'] ?? 0;
        $instance->restApiMaxClaimableItems = $data['restApiMaxClaimableItems'] ?? 0;
        $instance->tptMode = $data['tptMode'] ?? false;
        return $instance;
    }
}