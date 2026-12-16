<?php
// Copy this file to config.php and change the values to match your MySQL setup.
$pdo = new PDO(
    'mysql:host=localhost;dbname=inventory_system;charset=utf8mb4',
    'root',   // MySQL username (XAMPP default)
    '',       // MySQL password (XAMPP default is empty)
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
