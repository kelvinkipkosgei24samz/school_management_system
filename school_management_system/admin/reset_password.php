<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

include __DIR__ . "/../db.php";

$error = '';
$success = '';
$type = '';
$id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
} else {
    $type = $_GET['type'] ?? '';
    $id = $_GET['id'] ?? '';
}

if (!in_array($type, ['student', 'teacher', 'parent'])) {
    $error = 'Invalid user type';
}

// for numeric identifiers (parents) ensure digits, otherwise allow strings
if ($type === 'parent') {
    if (!ctype_digit(strval($id))) {
        $error = 'Invalid user identifier';
    }
} else {
    // allow alphanumeric IDs for students/teachers
    if ($id === '') {
        $error = 'Invalid user identifier';
    }
}

$name = '';
if (!$error) {
    // choose table and identifier field; students use adm_no (string)
    if ($type === 'student') {
        $table = 'students';
        $id_field = 'adm_no';
        $param_type = 's';
    } elseif ($type === 'teacher') {
        $table = 'teachers';
        $id_field = 'tsc_no';
        $param_type = 's';
    } else {
        $table = 'parents';
        $id_field = 'parent_id';
        $param_type = 'i';
    }

    // determine correct name column dynamically
    $name_col = get_name_column($conn, $table) ?: 'name';
    $stmt = $conn->prepare("SELECT `$name_col` AS name FROM $table WHERE $id_field = ?");
    $stmt->bind_param($param_type, $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $name = $row['name'] ?? '';
    } else {
        $error = 'User not found';
    }
}

// handle submission after name lookup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($new_password) || empty($confirm_password)) {
        $error = 'Both password fields are required';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($new_password) < 8) {
        $error = 'New password must be at least 8 characters and contain at least one uppercase letter and one number';
    } elseif (!preg_match('/[A-Z]/', $new_password)) {
        $error = 'New password must contain at least one uppercase letter';
    } elseif (!preg_match('/[0-9]/', $new_password)) {
        $error = 'New password must contain at least one number';
    } else {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE $id_field = ?");
        // choose bind type for id
        if ($param_type === 'i') {
            $stmt->bind_param('si', $hash, $id);
        } else {
            $stmt->bind_param('ss', $hash, $id);
        }
        if ($stmt->execute()) {
            $success = 'Password reset successfully';
        } else {
            $error = 'Database error while updating';
        }
    }
}

// determine back link
$back_link = 'manage_' . ($type === 'student' ? 'students' : ($type === 'teacher' ? 'teachers' : 'parents')) . '.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 20px; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        .form-group { margin: 20px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; background: #007bff; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 20px; }
        button:hover { background: #0069d9; }
        .back-link { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Password<?php echo $name ? " for " . htmlspecialchars($name) : ''; ?></h2>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST">
            <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div class="form-group">
                <label>New Password:</label>
                <input type="password" name="new_password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password:</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit">Reset Password</button>
        </form>
        <?php endif; ?>

        <a href="<?php echo htmlspecialchars($back_link); ?>" class="back-link">← Back to Manage <?php echo ucfirst($type); ?>s</a>
    </div>
    <script>
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const pw = this.new_password.value;
                const cpw = this.confirm_password.value;
                if (pw.length < 8 || !/[A-Z]/.test(pw) || !/[0-9]/.test(pw)) {
                    alert('Password must be at least 8 characters and include at least one uppercase letter and one number');
                    e.preventDefault();
                    return;
                }
                if (pw !== cpw) {
                    alert('Passwords do not match');
                    e.preventDefault();
                }
            });
        }
    </script>
</body>
</html>