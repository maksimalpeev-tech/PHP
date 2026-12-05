<?php
declare(strict_types=1);

require_once 'config.php';

function dbConnect(): mysqli
{
    $db = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if ($db === false) {
        die('Не удалось подключиться к базе данных');
    }
    mysqli_set_charset($db, DB_CHARSET);
    return $db;
}


function clean(mysqli $db, string $value): string
{
    return mysqli_real_escape_string(
        $db,
        htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8')
    );
}


function addMessage(mysqli $db, string $name, string $email, string $msg): bool
{
    $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
    return mysqli_query($db, $sql);
}

function deleteMessage(mysqli $db, int $id): bool
{
    return mysqli_query($db, "DELETE FROM msgs WHERE id = $id");
}


function getMessages(mysqli $db): mysqli_result
{
    $result = mysqli_query($db, "SELECT * FROM msgs ORDER BY id DESC");
    if ($result === false) {
        die('Ошибка выборки записей');
    }
    return $result;
}

$db = dbConnect();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = clean($db, (string)($_POST['name'] ?? ''));
    $email = clean($db, (string)($_POST['email'] ?? ''));
    $msg   = clean($db, (string)($_POST['msg'] ?? ''));

    if ($name !== '' && $msg !== '') {
        addMessage($db, $name, $email, $msg);
    }

    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    if ($id > 0) {
        deleteMessage($db, $id);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


$result = getMessages($db);
$count  = mysqli_num_rows($result);
mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

Ваше имя:<br>
<input type="text" name="name"><br>
Ваш E-mail:<br>
<input type="email" name="email"><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5"></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<p>Записей в гостевой книге: <?= $count ?></p>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
	<hr>
	<p><b><?= $row['name'] ?></b> &lt;<?= $row['email'] ?>&gt;</p>
	<p><?= nl2br($row['msg']) ?></p>
	<p><a href="?del=<?= (int)$row['id'] ?>"
	      onclick="return confirm('Удалить эту запись?');">Удалить</a></p>
<?php endwhile; ?>

</body>
</html>