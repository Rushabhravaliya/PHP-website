<?php
// db.php
$host = 'sql100.infinityfree.com'; // MySQL Hostname from vPanel
$dbname = 'if0_41671330_anime_store'; // REPLACE with your Database Name from vPanel
$user = 'if0_41671330';
$pass = 'Rku990Rku'; // REPLACE with your vPanel Password (hidden under *****)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If the database doesn't exist yet, we don't want to crash on every page.
    $pdo = null;
    $db_error = $e->getMessage();
}
?>