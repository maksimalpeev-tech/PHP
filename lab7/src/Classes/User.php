<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс User — пользователь сайта.
 *
 * Хранит имя, логин и пароль.
 * Свойства объявлены через продвижение параметров конструктора (PHP 8+).
 * Свойство password приватное — инкапсуляция.
 */
class User
{
    /**
     * Конструктор с продвижением параметров до свойств.
     *
     * @param string $name     Имя пользователя (публичное свойство)
     * @param string $login    Логин пользователя (публичное свойство)
     * @param string $password Пароль пользователя (приватное свойство)
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo 'Имя: ' . htmlspecialchars($this->name) . '<br>';
        echo 'Логин: ' . htmlspecialchars($this->login) . '<br>';
        echo 'Пароль: ' . str_repeat('*', strlen($this->password)) . '<br>';
    }

    /**
     * Деструктор — вызывается при уничтожении объекта.
     */
    public function __destruct()
    {
        echo 'Пользователь [' . htmlspecialchars($this->login) . '] удален.<br>';
    }
}