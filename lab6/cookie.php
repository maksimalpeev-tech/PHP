<?php
declare(strict_types=1);

/**
 * Устанавливает куки с количеством посещений и датой последнего визита.
 *
 * @param string $name   Имя куки
 * @param string $value  Значение
 * @param int    $expire Время жизни в секундах
 * @return void
 */
function setVisitCookie(string $name, string $value, int $expire): void
{
    setcookie($name, $value, time() + $expire, '/', '', false, true);
}

/* ЗАДАНИЕ 1 */
$visits = 0;
$lastVisit = '';

// Читаем существующие куки
if (isset($_COOKIE['visits'])) {
    $visits = (int) $_COOKIE['visits'];
}
if (isset($_COOKIE['last_visit'])) {
    $lastVisit = htmlspecialchars(trim($_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
}

// Увеличиваем счётчик
$visits++;

// Устанавливаем куки на 1 сутки (86400 секунд)
setVisitCookie('visits', (string) $visits, 86400);
setVisitCookie('last_visit', date('d-m-Y H:i:s'), 86400);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
/* ЗАДАНИЕ 2 */
if ($visits === 1) {
    echo '<p><b>Добро пожаловать!</b></p>';
} else {
    echo '<p><b>Вы зашли на страницу ' . $visits . ' раз.</b></p>';
    echo '<p><b>Последнее посещение: ' . $lastVisit . '</b></p>';
}
?>

</body>
</html>