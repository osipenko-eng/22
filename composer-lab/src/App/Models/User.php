<?php

namespace App\Models;

class User
{
    private int $id;
    private string $name;
    private string $email;
    private int $age;

    public function __construct(int $id, string $name, string $email, int $age)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function getInfo(): string
    {
        return "{$this->name} ({$this->email}), возраст: {$this->age}";
    }
}
