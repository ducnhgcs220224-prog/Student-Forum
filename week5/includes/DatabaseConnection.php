<?php
$dsn = 'mysql:host=localhost;dbname=my_database;charset=utf8mb4';
$username = 'root';   // mặc định XAMPP không có mật khẩu
$password = '';

$pdo = new PDO($dsn, $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
