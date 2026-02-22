<?php
// old placeholder – redirect to new child details page
session_start();
if (!isset($_SESSION['parent'])) {
    header('Location: ../index.php');
    exit();
}
// if a student_id parameter is present, pass it through, otherwise go to dashboard
if (isset($_GET['student_id'])) {
    header('Location: view_child.php?student_id=' . intval($_GET['student_id']));
} else {
    header('Location: dashboard.php');
}
exit();
?>