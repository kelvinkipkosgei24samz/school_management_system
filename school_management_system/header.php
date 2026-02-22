<?php
// common header to include on every page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// logout link handling if someone uses header directly
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit();
}

// session timeout is already handled in db.php, so ensure db.php is included after header if needed
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>School System</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<div class="navbar">
    <a href="/index.php">Home</a>
    <?php if (isset($_SESSION['teacher'])): ?>
        <a href="/teacher/dashboard.php">Dashboard</a>
    <?php elseif (isset($_SESSION['student'])): ?>
        <a href="/student/dashboard.php">Dashboard</a>
    <?php elseif (isset($_SESSION['parent'])): ?>
        <a href="/parent/dashboard.php">Dashboard</a>
    <?php elseif (isset($_SESSION['admin'])): ?>
        <a href="/admin/dashboard.php">Dashboard</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['student']) || isset($_SESSION['teacher']) || isset($_SESSION['parent']) || isset($_SESSION['admin'])): ?>
        <a href="/index.php?logout=1" class="logout-link">Logout</a>
    <?php endif; ?>
</div>
<div class="container">