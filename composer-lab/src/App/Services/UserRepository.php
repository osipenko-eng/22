<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\User;

class UserRepository
{
    /** @var User[] */
    private array $users;

    public function __construct()
    {
        $this->users = [
            new User(1, 'Анна', 'anna@example.com', 22),
            new User(2, 'Борис', 'boris@example.com', 25),
            new User(3, 'Вера', 'vera@example.com', 30),
        ];
    }

    public function findById(int $id): User
    {
        foreach ($this->users as $user) {
            if ($user->getId() === $id) {
                return $user;
            }
        }

        throw new NotFoundException('Пользователь', $id);
    }

    public function findAll(): array
    {
        return $this->users;
    }
}
