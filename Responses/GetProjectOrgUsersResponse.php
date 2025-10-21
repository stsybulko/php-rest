<?php

namespace Responses;

use Model\User;

class GetProjectOrgUsersResponse
{
    /** @var User[] */
    public $users = [];

    /**
     * @param string $json
     * @return self
     */
    public static function fromJson($json): array
    {
        $data = json_decode($json, true);

        $instance = new self();
        if (is_array($data)) {
            foreach ($data as $user) {
                $instance->users[] = User::fromArray($user);
            }
        }

        return $instance->users;
    }
}