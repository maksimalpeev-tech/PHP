<?php
declare(strict_types=1);
function setVisitCookie(string $name, string $value, int $expire): void
{
    setcookie($name, $value, time() + $expire, '/', '', false, true);
}

$visits = 0;
$lastVisit = '';

if (isset($_COOKIE['visits'])) {
    $visits = (int) $_COOKIE['visits'];
}
if (isset($_COOKIE['last_visit'])) {
    $lastVisit = htmlspecialchars(trim($_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
}

$visits++;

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
