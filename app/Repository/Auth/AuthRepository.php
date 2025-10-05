<?php

namespace App\Repository\Auth;

use App\DTO\Auth\AuthDTO;
use App\Models\User;
use App\Repository\BaseRepository;

class AuthRepository
{
    public function __construct(private User $user)
    {
    }

    public function createUser(AuthDTO $authDTO)
    {
        $data = [
            'name' => $authDTO->name,
            'email' => $authDTO->email,
            'password' => $authDTO->password,
        ];
        $this->user->create($data);

    }
}
