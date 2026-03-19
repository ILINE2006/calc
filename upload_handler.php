<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: login.php');
    exit();
}

$uploadDir = 'uploads/';
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'doc', 'docx'];

if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
    $fileName = $_FILES['file']['name'];
    $fileTmp = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedTypes)) {
        echo 'Недопустимый тип файла';
        echo '<br><a href="upload.php">Назад</a>';
        exit();
    }
    
    if ($fileSize > 5000000) {
        echo 'Файл слишком большой (макс 5MB)';
        echo '<br><a href="upload.php">Назад</a>';
        exit();
    }
    
    $newName = time() . '_' . $fileName;
    $uploadPath = $uploadDir . $newName;
    
    if (move_uploaded_file($fileTmp, $uploadPath)) {
        echo 'Файл успешно загружен';
        echo '<br><a href="upload.php">Загрузить ещё</a>';
        echo '<br><a href="profile.php">В профиль</a>';
    } else {
        echo 'Ошибка при загрузке файла';
        echo '<br><a href="upload.php">Назад</a>';
    }
} else {
    echo 'Ошибка загрузки. Код ошибки: ' . $_FILES['file']['error'];
    echo '<br><a href="upload.php">Назад</a>';
}
?>