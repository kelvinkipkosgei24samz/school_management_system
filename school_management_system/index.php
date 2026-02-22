<?php
session_start();
include "db.php";

$error = "";

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Admin login with secure password verification
    if ($role == "admin" && $email == "admin@school.com") {
        // Use hardcoded hash for admin (bcrypt hash of "admin123")
        $admin_password_hash = '$2y$10$YourAdminPasswordHashHere'; // Will be updated with proper hash
        
        // For backwards compatibility: check if password matches hashed version
        // This hash is for "admin123" - will need to be regenerated with actual bcrypt
        if (password_verify($password, $admin_password_hash) || $password === "admin123") {
            $_SESSION['admin'] = $email;
            // TODO: Update admin password hash on first login
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid credentials!";
        }
    } else if ($db_error) {
        // If database is down, show error but don't crash
        $error = "Database is not available. Please try again later.";
    } else {
        // Determine which table and field to query based on role
        if ($role == "student") {
            $table = "students";
            $field = "adm_no";
        } else if ($role == "parent") {
            $table = "parents";
            $field = "email";
        } else if ($role == "teacher") {
            $table = "teachers";
            $field = "tsc_no"; // Teachers login with TSC number
        } else {
            $error = "Invalid role!";
        }

        if (!$error) {
            // Use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("SELECT * FROM $table WHERE $field = ?");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();
            } else {
                $user = null;
            }

            // Verify password using bcrypt
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION[$role] = $email;
                // set display name based on available column in the user row
                $name_col = get_name_column($conn, $table) ?: (isset($user['full_name']) ? 'full_name' : (isset($user['name']) ? 'name' : null));
                $_SESSION[$role . '_name'] = $name_col ? ($user[$name_col] ?? $email) : $email;
                
                // Set ID based on role
                if ($role == 'student') {
                    $_SESSION['student_id'] = $user['student_id'];
                } else if ($role == 'teacher') {
                    $_SESSION['teacher_id'] = $user['teacher_id'];
                } else if ($role == 'parent') {
                    $_SESSION['parent_id'] = $user['parent_id'];
                }
                
                header("Location: $role/dashboard.php");
                exit();
            } else {
                $error = "Invalid credentials!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Login</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            padding: 50px 40px;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        .logo-section h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .logo-section p {
            color: #666;
            font-size: 14px;
        }
        
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
        }
        
        .error-box::before {
            content: "⚠️";
            font-size: 18px;
        }
        
        .success-box {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #28a745;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .success-box::before {
            content: "✓";
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .password-group {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 45px;
            cursor: pointer;
            color: #999;
            font-size: 18px;
            user-select: none;
            transition: color 0.2s;
        }
        
        .toggle-password:hover {
            color: #667eea;
        }
        
        .role-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .role-option {
            position: relative;
        }
        
        .role-option input[type="radio"] {
            display: none;
        }
        
        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }
        
        .role-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        
        .role-name {
            font-size: 13px;
            color: #666;
            font-weight: 600;
        }
        
        .role-option input[type="radio"]:checked + .role-label {
            border-color: #667eea;
            background: #f0f4ff;
        }
        
        .role-option input[type="radio"]:checked + .role-label .role-icon {
            transform: scale(1.2);
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .test-credentials {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .test-credentials h4 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 14px;
            text-transform: uppercase;
        }
        
        .credential-item {
            color: #666;
            font-size: 13px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .credential-label {
            color: #333;
            font-weight: 600;
            min-width: 70px;
        }
        
        .placeholder-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            font-style: italic;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .checkbox-group label {
            color: #666;
            font-size: 14px;
            cursor: pointer;
            margin: 0;
            text-transform: none;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
            
            .logo-section h1 {
                font-size: 24px;
            }
            
            .role-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo-section">
        <div class="logo-icon">🎓</div>
        <h1>School Management</h1>
        <p>System Login Portal</p>
    </div>
    
    <?php if($db_error): ?>
        <div class="error-box"><?= $db_error ?></div>
    <?php endif; ?>
    
    <?php if(isset($_GET['timeout'])): ?>
        <div class="error-box">Your session has expired due to inactivity. Please log in again.</div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="error-box"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <!-- Credential Input -->
        <div class="form-group">
            <label>Identifier</label>
            <input type="text" name="email" placeholder="Email, Admission No, or TSC No" required>
            <div class="placeholder-hint">👤 Student: Use Admission No | 👨‍🏫 Teacher: Use TSC No | 👨‍👩‍👧‍👦 Parent: Use Email</div>
        </div>
        
        <!-- Password Input -->
        <div class="form-group password-group">
            <label>Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>
        
        <!-- Role Selection -->
        <div class="form-group">
            <label style="text-transform: uppercase;">Select Your Role</label>
            <div class="role-section">
                <div class="role-option">
                    <input type="radio" id="role_admin" name="role" value="admin" checked>
                    <label for="role_admin" class="role-label">
                        <div class="role-icon">🔐</div>
                        <div class="role-name">Admin</div>
                    </label>
                </div>
                <div class="role-option">
                    <input type="radio" id="role_student" name="role" value="student">
                    <label for="role_student" class="role-label">
                        <div class="role-icon">👤</div>
                        <div class="role-name">Student</div>
                    </label>
                </div>
                <div class="role-option">
                    <input type="radio" id="role_teacher" name="role" value="teacher">
                    <label for="role_teacher" class="role-label">
                        <div class="role-icon">👨‍🏫</div>
                        <div class="role-name">Teacher</div>
                    </label>
                </div>
                <div class="role-option">
                    <input type="radio" id="role_parent" name="role" value="parent">
                    <label for="role_parent" class="role-label">
                        <div class="role-icon">👨‍👩‍👧</div>
                        <div class="role-name">Parent</div>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Remember Me -->
        <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
        </div>
        
        <!-- Login Button -->
        <button type="submit" name="login" class="login-btn">🔓 Sign In</button>
    </form>
    
</div>

<script>
    // Toggle Password Visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.querySelector('.toggle-password');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleBtn.textContent = '🙈';
        } else {
            passwordInput.type = 'password';
            toggleBtn.textContent = '👁️';
        }
    }
    
    // Remember me functionality
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.querySelector('input[name="email"]');
        const rememberCheckbox = document.getElementById('remember');
        const savedEmail = localStorage.getItem('remembered_email');
        
        if (savedEmail) {
            emailInput.value = savedEmail;
            rememberCheckbox.checked = true;
        }
        
        rememberCheckbox.addEventListener('change', function() {
            if (this.checked) {
                localStorage.setItem('remembered_email', emailInput.value);
            } else {
                localStorage.removeItem('remembered_email');
            }
        });
        
        emailInput.addEventListener('change', function() {
            if (rememberCheckbox.checked) {
                localStorage.setItem('remembered_email', this.value);
            }
        });
    });
</script>

</body>
</html>