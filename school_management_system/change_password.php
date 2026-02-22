<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['student']) && !isset($_SESSION['teacher']) && !isset($_SESSION['parent']) && !isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

include "db.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } elseif (strlen($new_password) < 8) {
        $error = 'New password must be at least 8 characters and contain at least one uppercase letter and one number';
    } elseif (!preg_match('/[A-Z]/', $new_password)) {
        $error = 'New password must contain at least one uppercase letter';
    } elseif (!preg_match('/[0-9]/', $new_password)) {
        $error = 'New password must contain at least one number';
    } else {
        // Determine user type and get current password
        $current_password_hash = '';
        
        if (isset($_SESSION['student'])) {
            $student_id = $_SESSION['student'];
            $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM students WHERE student_id=$student_id"));
            if ($res) $current_password_hash = $res['password'];
        } elseif (isset($_SESSION['teacher'])) {
            $teacher_id = $_SESSION['teacher'];
            $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM teachers WHERE teacher_id=$teacher_id"));
            if ($res) $current_password_hash = $res['password'];
        } elseif (isset($_SESSION['parent'])) {
            $parent_id = $_SESSION['parent'];
            $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM parents WHERE parent_id=$parent_id"));
            if ($res) $current_password_hash = $res['password'];
        } elseif (isset($_SESSION['admin'])) {
            // Admin password is plain text hash
            $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM admin_users WHERE admin_id=1"));
            if ($res) $current_password_hash = $res['password'];
        }
        
        // Verify old password
        if (isset($_SESSION['admin'])) {
            // Admin uses password_hash
            $password_valid = password_verify($old_password, $current_password_hash);
        } else {
            // Student, teacher, parent use password_verify with bcrypt
            $password_valid = password_verify($old_password, $current_password_hash);
        }
        
        if (!$password_valid) {
            $error = 'Current password is incorrect';
        } else {
            // Hash new password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password
            if (isset($_SESSION['student'])) {
                mysqli_query($conn, "UPDATE students SET password='$new_password_hash' WHERE student_id={$_SESSION['student']}");
            } elseif (isset($_SESSION['teacher'])) {
                mysqli_query($conn, "UPDATE teachers SET password='$new_password_hash' WHERE teacher_id={$_SESSION['teacher']}");
            } elseif (isset($_SESSION['parent'])) {
                mysqli_query($conn, "UPDATE parents SET password='$new_password_hash' WHERE parent_id={$_SESSION['parent']}");
            } elseif (isset($_SESSION['admin'])) {
                mysqli_query($conn, "UPDATE admin_users SET password='$new_password_hash' WHERE admin_id=1");
            }
            
            $success = 'Password changed successfully!';
        }
    }
}

// Determine user role and dashboard link
$dashboard_link = 'index.php';
$user_role = 'User';
if (isset($_SESSION['student'])) {
    $dashboard_link = 'student/dashboard.php';
    $user_role = 'Student';
} elseif (isset($_SESSION['teacher'])) {
    $dashboard_link = 'teacher/dashboard.php';
    $user_role = 'Teacher';
} elseif (isset($_SESSION['parent'])) {
    $dashboard_link = 'parent/dashboard.php';
    $user_role = 'Parent';
} elseif (isset($_SESSION['admin'])) {
    $dashboard_link = 'admin/dashboard.php';
    $user_role = 'Admin';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 20px; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        .form-group { margin: 20px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 20px; }
        button:hover { background: #45a049; }
        .back-link { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Current Password:</label>
                <input type="password" name="old_password" required>
            </div>
            
            <div class="form-group">
                <label>New Password:</label>
                <input type="password" name="new_password" required>
            </div>
            
            <div class="form-group">
                <label>Confirm New Password:</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit">Change Password</button>
        </form>
        
        <a href="<?php echo $dashboard_link; ?>" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>
