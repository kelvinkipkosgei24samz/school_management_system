<?php
// redirect to view_attendance page
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
header('Location: view_attendance.php');
exit();
?>