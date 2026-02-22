<?php
session_start();
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tsc_no'])) {
    $tsc_no = mysqli_real_escape_string($conn, $_POST['tsc_no']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    // Hash password securely using bcrypt
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // detect which column to use for the teacher's name
    $name_col = get_name_column($conn, 'teachers') ?: 'full_name';

    // prepared insert
    $stmt = $conn->prepare("INSERT INTO teachers (tsc_no, " . $name_col . ", subject, phone, password) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $tsc_no, $full_name, $subject, $phone, $password_hash);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: manage_teachers.php?success=1');
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        header('Location: manage_teachers.php?error=1');
    }
} else {
    header('Location: manage_teachers.php');
}
?>
