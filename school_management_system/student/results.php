<?php
// redirect to view_results page
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
header('Location: view_results.php');
exit();
?>