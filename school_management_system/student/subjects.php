<?php
// no subjects page implemented yet – redirect to dashboard
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
header('Location: dashboard.php');
exit();
?>