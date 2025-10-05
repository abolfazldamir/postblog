<?php

namespace App\DTO\Auth;

class AuthSetSession
{
    public string $email;
    public string $password;

    private function __construct( string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public static function fromRequest(array $data): self
    {
        return new self($data['email'], $data['password']);
    }
}
