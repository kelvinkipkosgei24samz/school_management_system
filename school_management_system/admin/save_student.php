<?php
// display errors to catch issues during save
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['adm_no'])) {
    $adm_no = mysqli_real_escape_string($conn, $_POST['adm_no']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $stream = mysqli_real_escape_string($conn, $_POST['stream']);
    $parent_id = intval($_POST['parent_id']);
    $password = $_POST['password'];

    // Hash password securely using bcrypt
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // detect students name column to insert into correct field
    $name_col = get_name_column($conn, 'students') ?: 'full_name';
    $columns = ['adm_no', $name_col, 'class', 'stream', 'parent_id', 'password'];
    $cols_sql = "(`" . implode('`,`', $columns) . "`)";
    $values = [$adm_no, $full_name, $class, $stream, $parent_id, $password_hash];
    
    // Use prepared statement instead of string concatenation
    $stmt = $conn->prepare("INSERT INTO students (adm_no, " . $name_col . ", class, stream, parent_id, password) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssisi", $adm_no, $full_name, $class, $stream, $parent_id, $password_hash);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: manage_students.php?success=1');
        } else {
            echo "Error: " . $stmt->error;
        }
    }
} else {
    header('Location: manage_students.php');
}
?>