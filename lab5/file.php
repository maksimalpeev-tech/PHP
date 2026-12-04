<?php
$dbFile = __DIR__ . '/db/users.txt';
$dbDir = __DIR__ . '/db';

if (!is_dir($dbDir)) {
    mkdir($dbDir, 0755, true);
}

if (!file_exists($dbFile)) {
    file_put_contents($dbFile, '');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    
    if ($fname !== '' && $lname !== '') {
        // Записываем имя и фамилию на разных строках
        $data = $fname . "\n" . $lname . "\n";
        file_put_contents($dbFile, $data, FILE_APPEND);
        
        // Перезагрузка страницы
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$lines = file($dbFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$users = [];
for ($i = 0; $i + 1 < count($lines); $i += 2) {
    $users[] = ['fname' => $lines[$i], 'lname' => $lines[$i + 1]];
}

$size = filesize($dbFile);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
Имя: <input type="text" name="fname" required><br>
Фамилия: <input type="text" name="lname" required><br>
<br>
<input type="submit" value="Отправить!">
</form>

<hr>

<?php if (count($users) > 0): ?>
<pre>
<?php foreach ($users as $i => $u): ?>
<?= ($i + 1) ?> <?= $u['fname'] ?>
  <?= $u['lname'] ?>

<?php endforeach; ?>
</pre>
<p>Размер файла: <?= $size ?> байт</p>
<?php else: ?>
<p>Файл пуст.</p>
<?php endif; ?>

</body>
</html>
