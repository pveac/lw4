<?php

namespace App;

use InvalidArgumentException;

class UserManager
{
    /** @var array<string, string> */
    private array $users = [];

    public function addUser(string $email, string $name): void
    {
        $email = strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Некорректный email');
        }

        if (!str_ends_with($email, '.ru')) {
            throw new InvalidArgumentException('Разрешены только адреса .ru');
        }

        if (trim($name) === '') {
            throw new InvalidArgumentException('Имя не может быть пустым');
        }

        if (isset($this->users[$email])) {
            throw new InvalidArgumentException('Такой email уже существует');
        }

        $this->users[$email] = trim($name);
    }

    public function removeUser(string $email): void
    {
        $email = strtolower(trim($email));

        if (!isset($this->users[$email])) {
            throw new InvalidArgumentException('Пользователь не найден');
        }

        unset($this->users[$email]);
    }

    public function getUser(string $email): ?string
    {
        $email = strtolower(trim($email));

        return $this->users[$email] ?? null;
    }
}
