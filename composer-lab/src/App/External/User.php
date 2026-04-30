<?php

namespace App\External;

/**
 * Имитация класса User из некоторой внешней библиотеки.
 * В реальном проекте этот класс был бы из vendor/.
 */
class User
{
    public function __construct(
        private string $username,
        private string $token
    ) {
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getToken(): string
    {
        return $this->token;
    }
}
