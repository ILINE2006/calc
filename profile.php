<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: login.php');
    exit();
}

$user = htmlspecialchars($_SESSION['user_login']);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Профиль</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Привет, <?php echo $user; ?>!</h2>
<p>Вы авторизованы.</p>
<a href="view_db.php">Просмотреть базу</a><br><br>
<a href="upload.php">Загрузить файл</a><br><br>
<a href="logout.php">Выйти</a>
</div>
</body>
</html>