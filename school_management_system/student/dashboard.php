<?php
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Get student details
if ($conn) {
    $student_query = mysqli_query($conn, "SELECT * FROM students WHERE student_id=$student_id");
    $student = mysqli_fetch_assoc($student_query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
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
    .student-info {
        background: #e8f4f8;
        padding: 15px;
        border-radius: 5px;
        margin: 20px 0;
    }
    .nav-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        margin-top: 40px;
    }
    .nav-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        transition: transform 0.3s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .nav-card:hover {
        transform: scale(1.05);
    }
    .nav-card h2 {
        margin: 0 0 10px 0;
        font-size: 24px;
    }
    .nav-card p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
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
        
        .nav-grid {
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        
        .nav-card {
            padding: 25px;
        }
        
        .nav-card h2 {
            font-size: 20px;
        }
        
        .nav-card p {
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
        
        .nav-grid {
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 20px;
        }
        
        .nav-card {
            padding: 15px;
        }
        
        .nav-card h2 {
            font-size: 18px;
        }
        
        .nav-card h3 {
            font-size: 14px;
        }
        
        .nav-card p {
            font-size: 11px;
        }
        
        .logout-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h1>Student Dashboard</h1>
    <div class="welcome">
        <p>Welcome, <?php echo htmlspecialchars($student_name); ?>!</p>
    </div>

    <?php if (isset($student)) { ?>
    <div class="student-info">
        <strong>Admission No:</strong> <?php echo htmlspecialchars($student['adm_no']); ?> | 
        <strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?> | 
        <strong>Stream:</strong> <?php echo htmlspecialchars($student['stream']); ?>
    </div>
    <?php } ?>

    <div class="nav-grid">
        <a href="view_attendance.php" class="nav-card">
            <h2>📋</h2>
            <h3>Attendance</h3>
            <p>View your attendance</p>
        </a>

        <a href="view_results.php" class="nav-card">
            <h2>📊</h2>
            <h3>Results</h3>
            <p>View your test scores</p>
        </a>

        <a href="view_comments.php" class="nav-card">
            <h2>💬</h2>
            <h3>Comments</h3>
            <p>Teacher feedback</p>
        </a>

        <a href="messages.php" class="nav-card" style="background: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%);">
            <h2>✉️</h2>
            <h3>Messages</h3>
            <p>View messages from teachers</p>
        </a>

        <a href="resources.php" class="nav-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <h2>📚</h2>
            <h3>Resources</h3>
            <p>Download learning materials</p>
        </a>

        <a href="timetable.php" class="nav-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <h2>📅</h2>
            <h3>Timetable</h3>
            <p>View your class schedule</p>
        </a>
    </div>

    <div style="text-align: center;">
        <a href="../index.php?logout=1" class="logout-btn">Logout</a>
    </div>
</div>

</body>
</html>