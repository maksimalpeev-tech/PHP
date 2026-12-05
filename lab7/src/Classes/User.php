<?php
declare(strict_types=1);

namespace App\Classes;
class User
{
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }
    public function showInfo(): void
    {
        echo 'Имя: ' . htmlspecialchars($this->name) . '<br>';
        echo 'Логин: ' . htmlspecialchars($this->login) . '<br>';
        echo 'Пароль: ' . htmlspecialchars($this->password) . '<br>';
    }
    public function getPassword(): string
    {
        return $this->password;
    }
    public function __destruct()
    {
        echo 'Пользователь [' . htmlspecialchars($this->login) . '] удален.<br>';
    }
}
