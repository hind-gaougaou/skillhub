<?php

declare(strict_types=1);
$host = getenv('DB_HOST') ?: 'mysql';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('MYSQL_DATABASE') ?: (getenv('DB_NAME') ?: 'skillhub_db');
$charset = 'utf8mb4';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('MYSQL_ROOT_PASSWORD') ?: (getenv('DB_PASS') ?: '');

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dsn, $user, $password, $options);



