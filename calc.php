<?php
$a = $_POST["a"] ?? '';
$b = $_POST["b"] ?? '';
$op = $_POST["op"] ?? '';

$errors = [];

if ($a === '' || $b === '') {
    echo 'Ошибка: поля не должны быть пустыми';
    echo '<br><a href="index.html">Назад</a>';
    exit();
}

if (!is_numeric($a) || !is_numeric($b)) {
    echo 'Ошибка: введите только числа';
    echo '<br><a href="index.html">Назад</a>';
    exit();
}

if ($op == 'div' && $b == 0) {
    echo 'Ошибка: на ноль делить нельзя';
    echo '<br><a href="index.html">Назад</a>';
    exit();
}

header("Location: result.php?a=$a&b=$b&op=$op");
exit();
?>