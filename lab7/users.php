<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автозагрузка классов: App\Classes\ИмяКласса → src/Classes/ИмяКласса.php
 *
 * @param string $class Полное имя класса с пространством имён
 * @return void
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes\\';
    if (str_starts_with($class, $prefix)) {
        $shortName = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/Classes/' . $shortName . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

echo '<h1>Пользователи</h1>';

// Три объекта класса User — параметры сразу в конструктор
$user1 = new User('Иван Петров', 'ivan', 'secret123');
$user2 = new User('Мария Сидорова', 'maria', 'pass456');
$user3 = new User('Алексей Иванов', 'alex', 'qwerty789');

// Объект класса SuperUser
$user = new SuperUser('Администратор', 'admin', 'adminPass', 'admin');

$user1->showInfo();
echo '<hr>';
$user2->showInfo();
echo '<hr>';
$user3->showInfo();
echo '<hr>';
$user->showInfo();
echo '<hr>';