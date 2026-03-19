<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Ответ</title>
</head>
<body>
<div class="box">
<?php
$a = $_GET["a"] ?? 0;
$b = $_GET["b"] ?? 0;
$op = $_GET["op"] ?? '';
$res = 0;

if ($op == "plus")
    $res = $a + $b;
if ($op == "minus")
    $res = $a - $b;
if ($op == "mul")
    $res = $a * $b;
if ($op == "div" && $b != 0)
    $res = $a / $b;

echo "Ответ: " . htmlspecialchars($res);
?>
<br><br>
<a href="index.html">Назад</a>
</div>
</body>
</html>