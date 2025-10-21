<?php

namespace Requests;

class LoginRequest
{
    /** @var string */
    public $username;

    /** @var string */
    public $password;

    /** @var string */
    public $grant_type;

    public function __construct(string $username, string $password, string $grant_type = 'password')
    {
        $this->username = $username;
        $this->password = $password;
        $this->grant_type = $grant_type;
    }

    /**
     * Return the string for x-www-form-urlencoded body.
     */
    public function toFormUrlEncoded(): array
    {
        return [
            'grant_type' => $this->grant_type,
            'username' => $this->username,
            'password' => $this->password,
        ];
        
    }
}
?>