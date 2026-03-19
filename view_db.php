<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: login.php');
    exit();
}

$file = 'phpTaskDB.php';
$content = file_get_contents($file);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Просмотр базы</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box" style="width: 400px;">
<h2>Содержимое phpTaskDB.php</h2>
<pre><?php echo htmlspecialchars($content); ?></pre>
<br>
<a href="profile.php">Назад в профиль</a>
</div>
</body>
</html>