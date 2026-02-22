<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

// Fetch statistics
$student_count = 0;
$parent_count = 0;
$teacher_count = 0;
$subject_count = 0;

if ($conn) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $student_count = $row['count'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM parents");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $parent_count = $row['count'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $teacher_count = $row['count'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM subjects");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $subject_count = $row['count'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .header {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .header h1 {
        color: #333;
        margin-bottom: 10px;
        font-size: 32px;
    }
    
    .header p {
        color: #666;
        font-size: 16px;
    }
    
    .logout-btn {
        display: inline-block;
        margin-top: 15px;
        background: #dc3545;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.3s;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }
    
    .logout-btn:hover {
        background: #c82333;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    }
    
    .stat-icon {
        font-size: 40px;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: bold;
        color: #667eea;
        margin-bottom: 10px;
    }
    
    .stat-label {
        color: #666;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .features-section h2 {
        color: white;
        margin-bottom: 20px;
        font-size: 24px;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .feature-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    }
    
    .feature-header {
        padding: 30px;
        color: white;
        text-align: center;
        font-size: 40px;
    }
    
    .feature-card:nth-child(1) .feature-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .feature-card:nth-child(2) .feature-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .feature-card:nth-child(3) .feature-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .feature-card:nth-child(4) .feature-header {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    .feature-body {
        padding: 20px;
        flex-grow: 1;
    }
    
    .feature-body h3 {
        color: #333;
        margin-bottom: 10px;
        font-size: 18px;
    }
    
    .feature-body p {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
    }
    
    .footer {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        font-size: 14px;
    }
    
    .quick-actions {
        background: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .quick-actions h3 {
        color: #333;
        margin-bottom: 20px;
        font-size: 18px;
    }
    
    .action-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
    }
    
    .action-btn {
        background: #667eea;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        text-align: center;
        transition: background 0.3s;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
    }
    
    .action-btn:hover {
        background: #764ba2;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        body { padding: 10px; }
        .container { max-width: 100%; }
        .header { padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; }
        .stats-grid { grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; }
        .stat-number { font-size: 24px; }
        .stat-icon { font-size: 30px; }
        .features-grid { grid-template-columns: 1fr; gap: 15px; }
        .feature-card { margin-bottom: 10px; }
        .feature-header { padding: 20px; font-size: 30px; }
        .feature-body { padding: 15px; }
        .quick-actions { padding: 15px; }
        .action-btn { padding: 10px 16px; font-size: 13px; width: 100%; }
        .logout-btn { padding: 12px 20px; font-size: 16px; }
    }
    
    @media (max-width: 480px) {
        .header h1 { font-size: 20px; }
        .stat-number { font-size: 20px; }
        .stats-grid { grid-template-columns: 1fr; }
        .feature-header { padding: 15px; font-size: 24px; }
        .feature-body h3 { font-size: 15px; }
        .feature-body p { font-size: 12px; }
        .action-btn { font-size: 12px; }
    }
</style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>🎓 Admin Dashboard</h1>
        <p>Manage your school's students, parents, teachers, and subjects</p>
        <a href="../index.php?logout=1" class="logout-btn">Logout</a>
    </div>
    
    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $student_count; ?></div>
            <div class="stat-label">Students</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👨‍👩‍👧‍👦</div>
            <div class="stat-number"><?php echo $parent_count; ?></div>
            <div class="stat-label">Parents</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👨‍🏫</div>
            <div class="stat-number"><?php echo $teacher_count; ?></div>
            <div class="stat-label">Teachers</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-number"><?php echo $subject_count; ?></div>
            <div class="stat-label">Subjects</div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3>⚡ Quick Actions</h3>
        <div class="action-buttons">
            <a href="manage_students.php" class="action-btn">+ Add Student</a>
            <a href="manage_parents.php" class="action-btn">+ Add Parent</a>
            <a href="manage_teachers.php" class="action-btn">+ Add Teacher</a>
            <a href="manage_subjects.php" class="action-btn">+ Add Subject</a>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="features-section">
        <h2>📋 Management Features</h2>
        <div class="features-grid">
            <a href="manage_students.php" class="feature-card">
                <div class="feature-header">👥</div>
                <div class="feature-body">
                    <h3>Student Management</h3>
                    <p>Add, view, and manage all student records and enrollment information.</p>
                </div>
            </a>
            
            <a href="manage_parents.php" class="feature-card">
                <div class="feature-header">👨‍👩‍👧‍👦</div>
                <div class="feature-body">
                    <h3>Parent Management</h3>
                    <p>Manage parent contact information and account details.</p>
                </div>
            </a>
            
            <a href="manage_teachers.php" class="feature-card">
                <div class="feature-header">👨‍🏫</div>
                <div class="feature-body">
                    <h3>Teacher Management</h3>
                    <p>Add and manage teacher profiles and subject assignments.</p>
                </div>
            </a>
            
            <a href="manage_subjects.php" class="feature-card">
                <div class="feature-header">📚</div>
                <div class="feature-body">
                    <h3>Subject Management</h3>
                    <p>Create and assign subjects to teachers.</p>
                </div>
            </a>
            
            <a href="sms.php" class="feature-card" style="background:#fff;">
                <div class="feature-header">📩</div>
                <div class="feature-body">
                    <h3>SMS Notifications</h3>
                    <p>Send text alerts to parents, teachers or students.</p>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <p>© 2026 School Management System. All rights reserved.</p>
    </div>
</div>

</body>
</html>