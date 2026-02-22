<?php
// redirect to comments interface
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
header('Location: add_comments.php');
exit();
?>