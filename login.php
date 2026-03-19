<?php
session_start();

if (isset($_SESSION['auth']) && $_SESSION['auth'] === true) {
    header('Location: profile.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Вход</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<form action="auth.php" method="post">
Логин <br>
<input type="text" name="login" required><br><br>
Пароль <br>
<input type="password" name="pass" required><br><br>
<input type="submit" value="Войти">
</form>
</div>
</body>
</html>