<?php
declare(strict_types=1);

/**
 * Записывает строку в текстовый файл.
 *
 * @param string $filename Путь к файлу
 * @param string $data     Данные для записи
 * @return bool Успешность записи
 */
function writeToFile(string $filename, string $data): bool
{
    return file_put_contents($filename, $data . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Читает все строки из текстового файла.
 *
 * @param string $filename Путь к файлу
 * @return array Массив строк
 */
function readFromFile(string $filename): array
{
    if (!file_exists($filename)) {
        return [];
    }
    return file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

define('DB_FILE', __DIR__ . '/db/users.txt');

// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim(strip_tags($_POST['fname'] ?? ''));
    $lname = trim(strip_tags($_POST['lname'] ?? ''));
    
    if ($fname !== '' && $lname !== '') {
        // Формируем запись: имя и фамилия на разных строках
        $line = htmlspecialchars($fname, ENT_QUOTES, 'UTF-8') . "\n" . htmlspecialchars($lname, ENT_QUOTES, 'UTF-8');
        
        // Записываем в файл
        if (writeToFile(DB_FILE, $line)) {
            // Редирект для предотвращения повторной отправки (PRG паттерн)
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = 'Ошибка при записи в файл. Проверьте права на папку db/';
        }
    } else {
        $error = 'Заполните оба поля!';
    }
}

$lines = readFromFile(DB_FILE);
$fileSize = file_exists(DB_FILE) ? filesize(DB_FILE) : 0;

$users = [];
for ($i = 0; $i < count($lines); $i += 2) {
    if (isset($lines[$i]) && isset($lines[$i + 1])) {
        $users[] = [
            'fname' => $lines[$i],
            'lname' => $lines[$i + 1]
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Запол
