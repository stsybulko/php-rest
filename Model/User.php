<?php

namespace Model;

class User
{
    /** @var bool */
    public $enabled;

    /** @var string */
    public $userName;

    /** @var string */
    public $firstName;

    /** @var string */
    public $lastName;

    /** @var string */
    public $email;

    /** @var string */
    public $userType;

    /** @var int */
    public $userId;

    /** @var bool */
    public $ssoUser;

    public static function fromArray($data): self
    {
        $instance = new self();
        $instance->enabled = $data['enabled'] ?? false;
        $instance->userName = $data['userName'] ?? '';
        $instance->firstName = $data['firstName'] ?? '';
        $instance->lastName = $data['lastName'] ?? '';
        $instance->email = $data['email'] ?? '';
        $instance->userType = $data['userType'] ?? '';
        $instance->userId = $data['userId'] ?? 0;
        $instance->ssoUser = $data['ssoUser'] ?? false;
        return $instance;
    }
}