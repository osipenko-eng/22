<?php

namespace App\Services;

use App\Models\User;
use App\External\User as ExternalUser;

class AuthService
{
    /**
     * Принимает объект нашего User и возвращает объект «внешнего» User,
     * имитируя процесс аутентификации через внешний сервис.
     */
    public function authenticate(User $user): ExternalUser
    {
        // Имитация генерации токена
        $token = base64_encode($user->getEmail() . ':' . time());

        return new ExternalUser($user->getName(), $token);
    }
}
