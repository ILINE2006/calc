<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Загрузка файлов</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h2>Загрузить файл</h2>
<form action="upload_handler.php" method="post" enctype="multipart/form-data">
Выберите файл <br>
<input type="file" name="file" required><br><br>
<input type="submit" value="Загрузить">
</form>
<br>
<a href="profile.php">Назад в профиль</a>
</div>
</body>
</html>