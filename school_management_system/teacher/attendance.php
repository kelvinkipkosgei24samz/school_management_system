<?php
// redirect to the real attendance page
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
header('Location: mark_attendance.php');
exit();
?>