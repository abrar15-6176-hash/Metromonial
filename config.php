<?php
// config.php
// Change these values to match your database
$dbHost = 'localhost';
$dbName = 'matrimonial';
$dbUser = 'root';
$dbPass = '';

function getConnection() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
}
