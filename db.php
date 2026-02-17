<?php 
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'TestDB';

$link = mysqli_connect($host, $user, $password, $database);

if (!$link){
    die('Ошибка подключения: ' . mysqli_connect_error()); // Исправлено!
}

mysqli_set_charset($link, "utf8mb4");
?>