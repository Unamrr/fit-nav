<?php
$host = 'sql111.infinityfree.com'; // Твой MySQL Hostname
$user = 'if0_43447083';            // Твой логин
$password = 'SNktk2zV';         // Пароль от аккаунта (тот, что ты придумала при регистрации)
$database = 'if0_43447083_fit';    // Имя твоей базы

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>