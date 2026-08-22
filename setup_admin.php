<?php
require_once "config.php";

$username = "admin";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM admins WHERE username=?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    $stmt = $pdo->prepare("UPDATE admins SET password=? WHERE username=?");
    $stmt->execute([$hash, $username]);
} else {
    $stmt = $pdo->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
    $stmt->execute([$username, $hash]);
}

echo "<h2>Admin created successfully.</h2>";
echo "<p>Username: <b>admin</b></p>";
echo "<p>Password: <b>admin123</b></p>";
echo "<p><strong>Delete setup_admin.php now.</strong></p>";
echo '<p><a href="login.php">Go to login</a></p>';
?>
