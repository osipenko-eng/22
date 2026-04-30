<?php

namespace App\Services;

use App\Models\User;

class GreeterService
{
    public function greet(User $user): string
    {
        return "Привет, {$user->getName()}! Добро пожаловать.";
    }
}
