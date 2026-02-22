<?php
include "../header.php";
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

if (!isset($_GET['resource_id']) || !is_numeric($_GET['resource_id'])) {
    header('Location: resources.php');
    exit();
}

$resource_id = intval($_GET['resource_id']);
$student_id = $_SESSION['student_id'];

// Verify the resource exists
$result = mysqli_query($conn, "SELECT * FROM resources WHERE resource_id = $resource_id");

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: resources.php');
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
    header('Location: resources.php');
}
?>
