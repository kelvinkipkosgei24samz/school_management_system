<?php
include "../header.php";
if (!isset($_SESSION['parent'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$parent_id = $_SESSION['parent_id'];

// Handle marking message as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $msg_id = intval($_GET['mark_read']);
    mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE message_id = $msg_id AND recipient_id = $parent_id");
}

// Fetch unread messages
$unread = mysqli_query($conn, "SELECT * FROM messages WHERE recipient_id = $parent_id AND recipient_type = 'parent' AND is_read = 0 ORDER BY date_sent DESC");

// Fetch read messages
$read = mysqli_query($conn, "SELECT * FROM messages WHERE recipient_id = $parent_id AND recipient_type = 'parent' AND is_read = 1 ORDER BY date_sent DESC LIMIT 50");
?>
<!DOCTYPE html>
<html>
<head>
<title>Messages</title>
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
    .message {
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 5px;
        border-left: 5px solid;
        transition: all 0.3s;
    }
    .message:hover {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .message-unread {
        background-color: #e8f4f8;
        border-left-color: #667eea;
    }
    .message-read {
        background-color: #f5f5f5;
        border-left-color: #ccc;
    }
    .message-title {
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }
    .message-content {
        color: #666;
        font-size: 14px;
        margin-bottom: 8px;
    }
    .message-time {
        font-size: 12px;
        color: #999;
    }
    .no-messages {
        text-align: center;
        color: #999;
        padding: 30px 0;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="container">
    <h1>✉️ Messages from Teachers</h1>
    
    <div class="section-title">Unread Messages</div>
    <div>
        <?php 
        $count = 0;
        if ($unread) {
            while ($msg = mysqli_fetch_assoc($unread)) {
                $count++;
                echo "<div class='message message-unread'>";
                echo "<div class='message-title'>From: " . htmlspecialchars($msg['sender_id']) . "</div>";
                echo "<div class='message-content'>" . htmlspecialchars($msg['message']) . "</div>";
                echo "<div class='message-time'>" . date('M d, Y h:i A', strtotime($msg['date_sent'])) . "</div>";
                echo "</div>";
            }
        }
        if ($count == 0) {
            echo "<div class='no-messages'>No unread messages</div>";
        }
        ?>
    </div>
    
    <div class="section-title">Read Messages</div>
    <div>
        <?php 
        $count = 0;
        if ($read) {
            while ($msg = mysqli_fetch_assoc($read)) {
                $count++;
                echo "<div class='message message-read'>";
                echo "<div class='message-title'>From: " . htmlspecialchars($msg['sender_id']) . "</div>";
                echo "<div class='message-content'>" . htmlspecialchars($msg['message']) . "</div>";
                echo "<div class='message-time'>" . date('M d, Y h:i A', strtotime($msg['date_sent'])) . "</div>";
                echo "</div>";
            }
        }
        if ($count == 0) {
            echo "<div class='no-messages'>No read messages</div>";
        }
        ?>
    </div>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
