<?php
include "../header.php";

// ensure teacher is allowed
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
?>

<h1>Teacher Dashboard</h1>
    <div class="welcome">
        <p>Welcome, <?php echo isset($_SESSION['teacher_name']) ? htmlspecialchars($_SESSION['teacher_name']) : 'Teacher'; ?>!</p>
    </div>

<!-- card grid -->
    <h1>Teacher Dashboard</h1>
    <div class="welcome">
        <p>Welcome, <?php echo isset($_SESSION['teacher_name']) ? htmlspecialchars($_SESSION['teacher_name']) : 'Teacher'; ?>!</p>
    </div>

    <div class="nav-grid">
        <a href="mark_attendance.php" class="nav-card">
            <h2>📋</h2>
            <h3>Mark Attendance</h3>
            <p>Record student attendance</p>
        </a>

        <a href="record_results.php" class="nav-card">
            <h2>📊</h2>
            <h3>Record Results</h3>
            <p>Enter student test marks</p>
        </a>


        <a href="add_comments.php" class="nav-card">
            <h2>💬</h2>
            <h3>Add Comments</h3>
            <p>Provide feedback to students</p>
        </a>

        <a href="messages.php" class="nav-card" style="background: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%);">
            <h2>✉️</h2>
            <h3>Messages</h3>
            <p>Send messages to students or parents</p>
        </a>

        <a href="analytics.php" class="nav-card" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); box-shadow: 0 4px 15px rgba(67,206,162,0.2); border: 2px solid #43cea2;">
            <h2 style="font-size:32px;">📈</h2>
            <h3>Analytics</h3>
            <p>View student performance trends visually</p>
        </a>

        <a href="notifications.php" class="nav-card" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);">
            <h2>🔔</h2>
            <h3>Notifications</h3>
            <p>View your notifications</p>
        </a>

        <a href="upload_resources.php" class="nav-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <h2>📚</h2>
            <h3>Upload Resources</h3>
            <p>Share learning materials with students</p>
        </a>

        <a href="schedule.php" class="nav-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <h2>📅</h2>
            <h3>Schedule</h3>
            <p>View your class timetable</p>
        </a>

        <a href="view_students.php" class="nav-card">
            <h2>👥</h2>
            <h3>View Students</h3>
            <p>See all students in class</p>
        </a>

        <a href="manage_attendance.php" class="nav-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h2>✏️</h2>
            <h3>Manage Attendance</h3>
            <p>Edit/Delete attendance records</p>
        </a>

        <a href="manage_results.php" class="nav-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h2>✏️</h2>
            <h3>Manage Results</h3>
            <p>Edit/Delete test results</p>
        </a>

        <a href="manage_comments.php" class="nav-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h2>✏️</h2>
            <h3>Manage Comments</h3>
            <p>Edit/Delete student comments</p>
        </a>

        <a href="../change_password.php" class="nav-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <h2>🔐</h2>
            <h3>Change Password</h3>
            <p>Update your password</p>
        </a>
    </div>

    <!-- footer is included automatically by footer.php -->
<?php include "../footer.php"; ?>