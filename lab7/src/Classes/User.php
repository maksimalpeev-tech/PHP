<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс User — пользователь сайта.
 *
 * Свойства объявлены через продвижение параметров конструктора.
 * Пароль приватный: доступ снаружи только через getPassword().
 */
class User
{
    /**
     * Конструктор с продвижением параметров до свойств.
     *
     * @param string $name     Имя пользователя
     * @param string $login    Логин пользователя
     * @param string $password Пароль пользователя
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /**
     * Выводит информацию о пользователе (включая пароль).
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo 'Имя: ' . htmlspecialchars($this->name) . '<br>';
        echo 'Логин: ' . htmlspecialchars($this->login) . '<br>';
        echo 'Пароль: ' . htmlspecialchars($this->password) . '<br>';
    }

    /**
     * Возвращает пароль пользователя.
     *
     * @return string Пароль
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Деструктор — вызывается при уничтожении объекта.
     */
    public function __destruct()
    {
        echo 'Пользователь [' . htmlspecialchars($this->login) . '] удален.<br>';
    }
}
