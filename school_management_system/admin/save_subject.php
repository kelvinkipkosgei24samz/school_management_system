<?php
include "../db.php";

$subject_name = $_POST['subject_name'];
$teacher_id = intval($_POST['teacher_id']);

// Use prepared statement for INSERT
$stmt = $conn->prepare("INSERT INTO subjects (subject_name, teacher_id) VALUES (?, ?)");
if ($stmt) {
    $stmt->bind_param("si", $subject_name, $teacher_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: manage_subjects.php");
?>
