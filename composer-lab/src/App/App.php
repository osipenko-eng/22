<?php

namespace App;

use App\Exceptions\ValidationException;
use App\Exceptions\NotFoundException;
use App\Models\User;
use App\Services\{AuthService, GreeterService, UserValidator, UserRepository};
use Utils\MathHelper;

class App
{
    private GreeterService $greeter;
    private AuthService $auth;
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->greeter = new GreeterService();
        $this->auth = new AuthService();
        $this->userRepository = new UserRepository();
    }

    public function run(): void
    {
        echo "=== Приложение запущено ===" . PHP_EOL . PHP_EOL;

        // --- Валидация и аутентификация ---
        echo "--- Валидация и аутентификация ---" . PHP_EOL;

        try {
            $user = UserValidator::validate('Анна', 'anna@example.com', 22);
            echo "Валидация: OK — " . $user->getInfo() . PHP_EOL;

            $externalUser = $this->auth->authenticate($user);
            echo "Аутентификация: OK — пользователь «" . $externalUser->getUsername() . "»" . PHP_EOL;
            echo "Токен: " . $externalUser->getToken() . PHP_EOL;
        } catch (ValidationException $e) {
            echo "ОШИБКА: " . $e->getMessage() . PHP_EOL;
        }

        echo PHP_EOL;

        // --- Приветствия ---
        echo "--- Приветствия ---" . PHP_EOL;
        $users = [
            new User(1, 'Анна', 'anna@example.com', 22),
            new User(2, 'Борис', 'boris@example.com', 25),
        ];

        foreach ($users as $user) {
            echo $this->greeter->greet($user) . PHP_EOL;
        }
        echo PHP_EOL;

        // --- Математика ---
        echo "--- Математика ---" . PHP_EOL;
        echo "5! = " . MathHelper::factorial(5) . PHP_EOL;

        $fibonacci = MathHelper::fibonacci(10);
        echo "Числа Фибоначчи: " . implode(', ', $fibonacci) . PHP_EOL;
        echo PHP_EOL;

        // --- Репозиторий пользователей ---
        echo "--- Репозиторий пользователей ---" . PHP_EOL;
        echo "Все пользователи:" . PHP_EOL;
        $allUsers = $this->userRepository->findAll();
        foreach ($allUsers as $user) {
            echo "  ID {$user->getId()}: " . $user->getInfo() . PHP_EOL;
        }
        echo PHP_EOL;

        echo "Поиск пользователя с ID 2:" . PHP_EOL;
        try {
            $foundUser = $this->userRepository->findById(2);
            echo "  Найден: " . $foundUser->getInfo() . PHP_EOL;
        } catch (NotFoundException $e) {
            echo "  ОШИБКА: " . $e->getMessage() . PHP_EOL;
        }
        echo PHP_EOL;

        echo "Поиск несуществующего пользователя с ID 999:" . PHP_EOL;
        try {
            $notFoundUser = $this->userRepository->findById(999);
            echo "  Найден: " . $notFoundUser->getInfo() . PHP_EOL;
        } catch (NotFoundException $e) {
            echo "  ОШИБКА: " . $e->getMessage() . PHP_EOL;
        }
    }
}
