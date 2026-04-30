<?php

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Models\User;

class UserValidator
{
    public static function validate(string $name, string $email, int $age): User
    {
        $errors = [];

        if (strlen($name) < 2) {
            $errors[] = "Имя должно содержать не менее 2 символов";
        }

        if (!str_contains($email, '@')) {
            $errors[] = "Некорректный адрес электронной почты";
        }

        if ($age < 0 || $age > 150) {
            $errors[] = "Возраст должен быть от 0 до 150";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        return new User(1, $name, $email, $age);
    }
}
