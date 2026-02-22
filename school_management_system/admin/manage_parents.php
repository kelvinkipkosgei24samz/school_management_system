<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

include "../db.php";

// Handle delete
if (isset($_GET['delete'])) {
    $parent_id = intval($_GET['delete']);
    if ($conn) {
        // Start transaction for safe deletion
        mysqli_query($conn, "START TRANSACTION");
        
        try {
            // Get all students linked to this parent using prepared statement
            $stmt = $conn->prepare("SELECT student_id FROM students WHERE parent_id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $parent_id);
                $stmt->execute();
                $students_result = $stmt->get_result();
                
                // Prepare delete statements
                $del_results = $conn->prepare("DELETE FROM results WHERE student_id = ?");
                $del_attend = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
                $del_comments = $conn->prepare("DELETE FROM comments WHERE student_id = ?");
                
                // Delete all related data for these students
                while ($student = $students_result->fetch_assoc()) {
                    $student_id = $student['student_id'];
                    if ($del_results) { $del_results->bind_param("i", $student_id); $del_results->execute(); }
                    if ($del_attend) { $del_attend->bind_param("i", $student_id); $del_attend->execute(); }
                    if ($del_comments) { $del_comments->bind_param("i", $student_id); $del_comments->execute(); }
                }
                
                if ($del_results) $del_results->close();
                if ($del_attend) $del_attend->close();
                if ($del_comments) $del_comments->close();
                $stmt->close();
            }
            
            // Delete the students using prepared statement
            $del_students = $conn->prepare("DELETE FROM students WHERE parent_id = ?");
            if ($del_students) {
                $del_students->bind_param("i", $parent_id);
                $del_students->execute();
                $del_students->close();
            }
            
            // Finally delete the parent using prepared statement
            $del_parent = $conn->prepare("DELETE FROM parents WHERE parent_id = ?");
            if ($del_parent) {
                $del_parent->bind_param("i", $parent_id);
                if ($del_parent->execute()) {
                    $del_parent->close();
                    mysqli_query($conn, "COMMIT");
                    header('Location: manage_parents.php?success=deleted');
                    exit();
                } else {
                    $del_parent->close();
                    mysqli_query($conn, "ROLLBACK");
                    $delete_error = "Error deleting parent: " . $conn->error;
                }
            } else {
                mysqli_query($conn, "ROLLBACK");
                $delete_error = "Error preparing statement: " . $conn->error;
            }
        } catch (Exception $e) {
            mysqli_query($conn, "ROLLBACK");
            $delete_error = "Error deleting parent: " . $e->getMessage();
        }
    }
}

// Fetch all parents
$parents = mysqli_query($conn, "SELECT * FROM parents ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Parents</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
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
        background: white;
        padding: 25px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .header h1 { color: #333; font-size: 28px; }
    .header a {
        background: #6c757d;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.3s;
    }
    .header a:hover { background: #5a6268; }
    
    .success-msg {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #28a745;
    }
    
    .form-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .form-section h2 {
        color: #333;
        margin-bottom: 20px;
        font-size: 20px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        color: #333;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
    }
    
    .form-group input {
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #667eea;
        background: #f8f9ff;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: transform 0.3s;
    }
    
    .btn-submit:hover { transform: translateY(-2px); }
    
    .table-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .table-section h2 {
        color: #333;
        margin-bottom: 20px;
        font-size: 20px;
    }
    
    .table-wrapper {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    table th {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }
    
    table td {
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
    }
    
    table tr:hover {
        background: #fff5f7;
    }
    
    .action-btns {
        display: flex;
        gap: 10px;
    }
    
    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        transition: background 0.3s;
    }
    
    .btn-delete:hover { background: #c82333; }

    .btn-reset {
        background: #007bff;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        transition: background 0.3s;
    }
    .btn-reset:hover { background: #0069d9; }
    
    .empty-msg {
        text-align: center;
        color: #666;
        padding: 30px 20px;
        font-size: 16px;
    }
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>👨‍👩‍👧‍👦 Manage Parents</h1>
        <a href="dashboard.php">← Back</a>
    </div>
    
    <?php if (isset($_GET['success'])) { ?>
        <div class="success-msg">✓ Parent operation completed successfully!</div>
    <?php } ?>
    
    <?php if (isset($delete_error)) { ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #f5c6cb;"><?php echo $delete_error; ?></div>
    <?php } ?>
    
    <div class="form-section">
        <h2>➕ Add New Parent</h2>
        <form method="POST" action="save_parent.php">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="text" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                    <small style="color: #666; margin-top: 5px; display: block;">Requirements: 8+ chars, 1 uppercase, 1 number</small>
                </div>
            </div>
            <button type="submit" class="btn-submit">💾 Save Parent</button>
        </form>
    </div>
    
    <div class="table-section">
        <h2>📋 All Parents</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($parents && mysqli_num_rows($parents) > 0) {
                        while ($row = mysqli_fetch_assoc($parents)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td><div class='action-btns'><button class='btn-reset' onclick=\"if(confirm('Reset password for this parent?')) window.location='reset_password.php?type=parent&id=" . $row['parent_id'] . "'\">🔑 Reset PW</button><button class='btn-delete' onclick=\"if(confirm('Delete this parent?')) window.location='manage_parents.php?delete=" . $row['parent_id'] . "'\">🗑️ Delete</button></div></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='empty-msg'>No parents found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>