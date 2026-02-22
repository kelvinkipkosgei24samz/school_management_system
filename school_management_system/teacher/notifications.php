<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$teacher_id = $_SESSION['teacher_id'];

// Handle marking notification as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $notif_id = intval($_GET['mark_read']);
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE notification_id = $notif_id");
}

// Fetch unread notifications
$unread = mysqli_query($conn, "SELECT * FROM notifications WHERE recipient_id = $teacher_id AND recipient_type = 'teacher' AND is_read = 0 ORDER BY created_at DESC");

// Fetch read notifications
$read = mysqli_query($conn, "SELECT * FROM notifications WHERE recipient_id = $teacher_id AND recipient_type = 'teacher' AND is_read = 1 ORDER BY created_at DESC LIMIT 50");
?>
<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 800px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .section-title {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-top: 30px;
        margin-bottom: 15px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 10px;
    }
    .notification {
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 5px;
        border-left: 5px solid;
        transition: all 0.3s;
    }
    .notification:hover {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .notification-unread {
        background-color: #e8f4f8;
        border-left-color: #667eea;
    }
    .notification-read {
        background-color: #f5f5f5;
        border-left-color: #ccc;
    }
    .notification-title {
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }
    .notification-message {
        color: #666;
        font-size: 14px;
        margin-bottom: 8px;
    }
    .notification-time {
        font-size: 12px;
        color: #999;
    }
    .notification-action {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 10px;
        background-color: #667eea;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
        font-size: 12px;
        text-decoration: none;
    }
    .notification-action:hover {
        background-color: #764ba2;
    }
    .no-notifications {
        text-align: center;
        color: #999;
        padding: 30px 0;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="container">
    <h1>🔔 Notifications</h1>
    
    <div class="section-title">Unread Notifications</div>
    <div>
        <?php 
        $count = 0;
        if ($unread) {
            while ($notif = mysqli_fetch_assoc($unread)) {
                $count++;
                echo "<div class='notification notification-unread'>";
                echo "<div class='notification-title'>" . htmlspecialchars($notif['title']) . "</div>";
                echo "<div class='notification-message'>" . htmlspecialchars($notif['message']) . "</div>";
                echo "<div class='notification-time'>" . date('M d, Y h:i A', strtotime($notif['created_at'])) . "</div>";
                echo "<a href='notifications.php?mark_read=" . $notif['notification_id'] . "' class='notification-action'>Mark as Read</a>";
                echo "</div>";
            }
        }
        if ($count == 0) {
            echo "<div class='no-notifications'>No unread notifications</div>";
        }
        ?>
    </div>
    
    <div class="section-title">Read Notifications</div>
    <div>
        <?php 
        $count = 0;
        if ($read) {
            while ($notif = mysqli_fetch_assoc($read)) {
                $count++;
                echo "<div class='notification notification-read'>";
                echo "<div class='notification-title'>" . htmlspecialchars($notif['title']) . "</div>";
                echo "<div class='notification-message'>" . htmlspecialchars($notif['message']) . "</div>";
                echo "<div class='notification-time'>" . date('M d, Y h:i A', strtotime($notif['created_at'])) . "</div>";
                echo "</div>";
            }
        }
        if ($count == 0) {
            echo "<div class='no-notifications'>No read notifications</div>";
        }
        ?>
    </div>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
