<?php
// Backend/api/config/db.php

$host = 'localhost';
$db   = 'aceenglish';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Để file gọi nó tự xử lý exception
$pdo = new PDO($dsn, $user, $pass, $options);
?>