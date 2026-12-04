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

// Константа с путём к файлу
define('DB_FILE', __DIR__ . '/db/users.txt');

// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim(strip_tags($_POST['fname'] ?? ''));
    $lname = trim(strip_tags($_POST['lname'] ?? ''));
    
    if ($fname !== '' && $lname !== '') {
        $line = htmlspecialchars($fname, ENT_QUOTES, 'UTF-8') . ' ' . htmlspecialchars($lname, ENT_QUOTES, 'UTF-8');
        
        if (writeToFile(DB_FILE, $line)) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = 'Ошибка при записи в файл. Проверьте права на папку db/';
        }
    } else {
        $error = 'Заполните оба поля!';
    }
}

$users = readFromFile(DB_FILE);
$fileSize = file_exists(DB_FILE) ? filesize(DB_FILE) : 0;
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

<h1>Заполните форму</h1>

<?php if (isset($error)): ?>
	<p style="color: red;"><b><?= $error ?></b></p>
<?php endif; ?>

<form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">

Имя: <input type="text" name="fname" required><br>
Фамилия: <input type="text" name="lname" required><br>

<br>

<input type="submit" value="Отправить!">

</form>

<hr>

<?php if (!empty($users)): ?>
<pre>
<?php foreach ($users as $num => $line): ?>
<?= ($num + 1) ?> <?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?>
<?php endforeach; ?>
</pre>
<p>Размер файла: <?= $fileSize ?> байт</p>
<?php else: ?>
<p>Файл пуст. Заполните форму выше.</p>
<?php endif; ?>

</body>
</html>
