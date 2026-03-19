<?php
session_start();

$users = include 'phpTaskDB.php';

$login = $_POST['login'] ?? '';
$pass = $_POST['pass'] ?? '';

$found = false;

foreach ($users as $user) {
    if ($user['login'] === $login && $user['password'] === $pass) {
        $found = true;
        break;
    }
}

if ($found) {
    // Куки
    setcookie('auth_user', $login, time() + 3600, '/');
    
    // Сессии
    $_SESSION['auth'] = true;
    $_SESSION['user_login'] = $login;
    
    header('Location: profile.php');
    exit();
} else {
    echo 'Неверный логин или пароль';
    echo '<br><a href="login.php">Назад</a>';
}
?>