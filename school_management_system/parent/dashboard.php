<?php
session_start();
if (!isset($_SESSION['parent'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$parent_id = $_SESSION['parent_id'];
$parent_name = $_SESSION['parent_name'];

// Get parent details
$parent_query = null;
if ($conn) {
    $parent_query = mysqli_query($conn, "SELECT * FROM parents WHERE parent_id=$parent_id");
    $parent = mysqli_fetch_assoc($parent_query);
}

// Get children (students linked to this parent)
$children = null;
if ($conn) {
    $student_name_col = get_name_column($conn, 'students') ?: 'full_name';
    $children = mysqli_query($conn, "SELECT s.*, s.`" . $student_name_col . "` AS student_name FROM students s WHERE parent_id=$parent_id ORDER BY s.`" . $student_name_col . "`");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Parent Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
    }
    .welcome {
        text-align: center;
        margin: 20px 0;
        color: #666;
    }
    .parent-info {
        background: #e8f4f8;
        padding: 15px;
        border-radius: 5px;
        margin: 20px 0;
    }
    h2 {
        color: #333;
        margin-top: 30px;
    }
    .students-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }
    .student-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .student-card h3 {
        margin: 0 0 10px 0;
    }
    .student-info {
        font-size: 14px;
        opacity: 0.9;
        line-height: 1.6;
    }
    .view-btn {
        display: inline-block;
        margin-top: 15px;
        background-color: rgba(255,255,255,0.3);
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    .view-btn:hover {
        background-color: rgba(255,255,255,0.5);
    }
    .logout-btn {
        display: inline-block;
        margin-top: 30px;
        background-color: #dc3545;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    .logout-btn:hover {
        background-color: #c82333;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .container {
            padding: 20px;
        }
        
        h1 {
            font-size: 24px;
        }
        
        h2 {
            font-size: 18px;
        }
        
        .students-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .student-card {
            padding: 15px;
        }
        
        .student-card h3 {
            font-size: 16px;
        }
        
        .student-info {
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .container {
            padding: 15px;
        }
        
        body {
            padding: 10px;
        }
        
        h1 {
            font-size: 20px;
        }
        
        h2 {
            font-size: 16px;
        }
        
        .students-grid {
            grid-template-columns: 1fr;
            gap: 10px;
            margin: 15px 0;
        }
        
        .student-card {
            padding: 15px;
        }
        
        .student-card h3 {
            font-size: 14px;
        }
        
        .student-info {
            font-size: 11px;
        }
        
        .view-btn {
            padding: 6px 10px;
            font-size: 12px;
        }
        
        .logout-btn {
            width: 100%;
            text-align: center;
            padding: 8px 10px;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h1>Parent Dashboard</h1>
    <div class="welcome">
        <p>Welcome, <?php echo htmlspecialchars($parent_name); ?>!</p>
    </div>

    <?php if (isset($parent)) { ?>
    <div class="parent-info">
        <strong>Email:</strong> <?php echo htmlspecialchars($parent['email']); ?> | 
        <strong>Phone:</strong> <?php echo htmlspecialchars($parent['phone']); ?>
    </div>
    <?php } ?>

    <div class="nav-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 30px 0;">
        <a href="child_performance.php" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); color: white; padding: 25px; border-radius: 10px; text-align: center; text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: transform 0.3s;">
            <h2 style="margin: 0 0 10px 0; font-size: 24px;">📊</h2>
            <h3 style="margin: 0; font-size: 16px;">Child Performance</h3>
            <p style="margin: 0; font-size: 14px; opacity: 0.9;">View academic analytics</p>
        </a>
        
        <a href="messages.php" style="background: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%); color: white; padding: 25px; border-radius: 10px; text-align: center; text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: transform 0.3s;">
            <h2 style="margin: 0 0 10px 0; font-size: 24px;">✉️</h2>
            <h3 style="margin: 0; font-size: 16px;">Messages</h3>
            <p style="margin: 0; font-size: 14px; opacity: 0.9;">From teachers</p>
        </a>
    </div>

    <h2>Your Children</h2>

    <div class="students-grid">
        <?php 
        if ($children) {
            while ($child = mysqli_fetch_assoc($children)) {
                echo "<div class='student-card'>";
                echo "<h3>" . htmlspecialchars($child['student_name'] ?? ($child['full_name'] ?? ($child['name'] ?? 'Student'))) . "</h3>";
                echo "<div class='student-info'>";
                echo "<strong>Adm No:</strong> " . htmlspecialchars($child['adm_no']) . "<br>";
                echo "<strong>Class:</strong> " . htmlspecialchars($child['class']) . " (" . htmlspecialchars($child['stream']) . ")<br>";
                echo "</div>";
                echo "<a href='view_child.php?student_id=" . $child['student_id'] . "' class='view-btn'>View Details</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No children found in the system.</p>";
        }
        ?>
    </div>

    <div style="text-align: center;">
        <a href="../index.php?logout=1" class="logout-btn">Logout</a>
    </div>
</div>

</body>
</html>