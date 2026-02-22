<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$success_message = '';
$error_message = '';

// Handle sending a message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipient_type'], $_POST['recipient_id'], $_POST['message'])) {
    $sender_id = $_SESSION['teacher_id'];
    $recipient_type = $_POST['recipient_type'];
    $recipient_id = intval($_POST['recipient_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date_sent = date('Y-m-d H:i:s');
    $sql = "INSERT INTO messages (sender_id, sender_type, recipient_id, recipient_type, message, date_sent) VALUES ($sender_id, 'teacher', $recipient_id, '$recipient_type', '$message', '$date_sent')";
    if (mysqli_query($conn, $sql)) {
        $success_message = "Message sent successfully!";
    } else {
        $error_message = "Error sending message: " . mysqli_error($conn);
    }
}

// Fetch students and parents for dropdowns
// detect which name column exists in `students` (some schemas use `full_name`, others use `name`)
$student_name_col = 'full_name';
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'full_name'");
if (!$col_check || mysqli_num_rows($col_check) == 0) {
    $student_name_col = 'name';
}
$students = mysqli_query($conn, "SELECT student_id, $student_name_col AS student_name FROM students ORDER BY $student_name_col");
if (!$students) {
    $error_message .= " [Error fetching students: " . mysqli_error($conn) . "]";
}

$parents = mysqli_query($conn, "SELECT parent_id, name FROM parents ORDER BY name");
if (!$parents) {
    $error_message .= " [Error fetching parents: " . mysqli_error($conn) . "]";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Send Message</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
    }
    .container {
        max-width: 500px;
        margin: 50px auto;
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: bold;
    }
    select, textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 14px;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
    }
    select:focus, textarea:focus {
        outline: none;
        border-color: #667eea;
    }
    textarea {
        resize: vertical;
        min-height: 120px;
    }
    button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.3s;
    }
    button:hover {
        transform: scale(1.02);
    }
    .success {
        background-color: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
    .error {
        background-color: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
</style>
</head>
<body>
<div class="container">
    <h1>✉️ Send Message</h1>
    
    <?php if ($success_message) { ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php } ?>
    
    <?php if ($error_message) { ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php } ?>
    
    <form method="post">
        <div class="form-group">
            <label for="recipient_type">Recipient Type:</label>
            <select name="recipient_type" id="recipient_type" required>
                <option value="">-- Select Type --</option>
                <option value="student">Student</option>
                <option value="parent">Parent</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="recipient_id">Recipient:</label>
            <select name="recipient_id" id="recipient_id" required>
                <option value="">-- Select Recipient --</option>
                <optgroup label="Students">
                    <?php 
                    if ($students) {
                        while($row = mysqli_fetch_assoc($students)) {
                            $display = isset($row['student_name']) ? $row['student_name'] : (isset($row['full_name']) ? $row['full_name'] : 'Student');
                            echo "<option value='{$row['student_id']}'>" . htmlspecialchars($display) . "</option>";
                        }
                    }
                    ?>
                </optgroup>
                <optgroup label="Parents">
                    <?php 
                    if ($parents) {
                        while($row = mysqli_fetch_assoc($parents)) {
                            echo "<option value='{$row['parent_id']}'>{$row['name']}</option>";
                        }
                    }
                    ?>
                </optgroup>
            </select>
        </div>
        
        <div class="form-group">
            <label for="message">Message:</label>
            <textarea name="message" id="message" required placeholder="Type your message here..."></textarea>
        </div>
        
        <button type="submit">Send Message</button>
    </form>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
