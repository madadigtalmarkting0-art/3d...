<?php
session_start();

$host = "localhost";
$db   = "fabify3d";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function isAdmin(): bool {
    return isset($_SESSION['admin_id']);
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header("Location: login.php");
        exit;
    }
}
?>
<?php

$host = "localhost";
$dbname = "fabify3d";
$username = "root";
$password = "";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname
);

if ($conn->connect_error) {

    http_response_code(500);

    die("Database connection failed");

}

$conn->set_charset("utf8mb4");


// Upload folder

$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {

    mkdir(
        $uploadDir,
        0777,
        true
    );

}

?>