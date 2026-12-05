<?php
declare(strict_types=1);

/**
 * Конфигурация подключения к MySQL.
 * Файл содержит секреты и не попадает в GitHub (.gitignore).
 */
define('DB_NAME', 'bergovvv_db');
define('DB_USER', 'bergovvv_db');        // пользователь БД из панели
define('DB_PASSWORD', 'ТВОЙ_ПАРОЛЬ');    // пароль БД из панели
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8mb4');