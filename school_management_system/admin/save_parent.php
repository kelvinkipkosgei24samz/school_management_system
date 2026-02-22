<?php
include "../db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$pass = $_POST['password'];

// Hash password securely using bcrypt
$password_hash = password_hash($pass, PASSWORD_DEFAULT);

// Use prepared statement
$stmt = $conn->prepare("INSERT INTO parents (name, phone, email, password) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("ssss", $name, $phone, $email, $password_hash);
    $stmt->execute();
    $stmt->close();
}

header("Location: manage_parents.php");
?>
