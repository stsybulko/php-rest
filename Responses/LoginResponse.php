<?php
namespace Responses;

class LoginResponse
{
    /** @var string|null */
    public $access_token;

    /** @var string|null */
    public $token_type;

    /** @var int|null */
    public $expires_in;

    /** @var string|null */
    public $scope;

    /** @var string|null */
    public $refresh_token;

    public static function fromJson($json): self
    {
        $data = json_decode($json, true);
        $instance = new self();
        $instance->access_token = $data['access_token'] ?? null;
        $instance->token_type = $data['token_type'] ?? null;
        $instance->expires_in = $data['expires_in'] ?? null;
        $instance->scope = $data['scope'] ?? null;
        $instance->refresh_token = $data['refresh_token'] ?? null;
        return $instance;
    }
}