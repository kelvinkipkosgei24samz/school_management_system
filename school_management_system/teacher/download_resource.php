<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

if (!isset($_GET['resource_id']) || !is_numeric($_GET['resource_id'])) {
    header('Location: upload_resources.php');
    exit();
}

$resource_id = intval($_GET['resource_id']);
$teacher_id = $_SESSION['teacher_id'];

// Verify the resource belongs to this teacher
$result = mysqli_query($conn, "SELECT * FROM resources WHERE resource_id = $resource_id AND teacher_id = $teacher_id");

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: upload_resources.php');
    exit();
}

$resource = mysqli_fetch_assoc($result);
$file_path = '../resources/' . $resource['file_path'];

if (file_exists($file_path)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $resource['file_name'] . '"');
    header('Content-Length: ' . filesize($file_path));
    readfile($file_path);
} else {
    header('Location: upload_resources.php');
}
?>
