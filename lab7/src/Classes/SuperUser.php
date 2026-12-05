<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс SuperUser — суперпользователь.
 *
 * Наследуется от User, добавляет публичное свойство role.
 */
class SuperUser extends User
{
    /**
     * Конструктор: первые три параметра передаются в родительский конструктор,
     * четвёртый (role) продвигается до свойства этого класса.
     *
     * @param string $name     Имя пользователя
     * @param string $login    Логин пользователя
     * @param string $password Пароль пользователя
     * @param string $role     Роль пользователя (admin, moderator и т.д.)
     */
    public function __construct(
        string $name,
        string $login,
        string $password,
        public string $role
    ) {
        parent::__construct($name, $login, $password);
    }

    /**
     * Перегруженный метод: выводит данные пользователя + роль.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo 'Роль: ' . htmlspecialchars($this->role) . '<br>';
    }
}