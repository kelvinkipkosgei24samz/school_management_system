<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

include "../db.php";

// Handle delete
if (isset($_GET['delete'])) {
    $adm_no = $_GET['delete'];
    if ($conn) {
        // First, get the student_id using prepared statement
        $stmt = $conn->prepare("SELECT student_id FROM students WHERE adm_no = ?");
        if ($stmt) {
            $stmt->bind_param("s", $adm_no);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();
            $stmt->close();
            
            if ($student) {
                $student_id = $student['student_id'];
                
                // Start transaction for safe deletion
                mysqli_query($conn, "START TRANSACTION");
                
                try {
                    // Delete related records using prepared statements
                    $del_stmt1 = $conn->prepare("DELETE FROM results WHERE student_id = ?");
                    $del_stmt2 = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
                    $del_stmt3 = $conn->prepare("DELETE FROM comments WHERE student_id = ?");
                    $del_stmt4 = $conn->prepare("DELETE FROM students WHERE student_id = ?");
                    
                    if ($del_stmt1) { $del_stmt1->bind_param("i", $student_id); $del_stmt1->execute(); $del_stmt1->close(); }
                    if ($del_stmt2) { $del_stmt2->bind_param("i", $student_id); $del_stmt2->execute(); $del_stmt2->close(); }
                    if ($del_stmt3) { $del_stmt3->bind_param("i", $student_id); $del_stmt3->execute(); $del_stmt3->close(); }
                    
                    if ($del_stmt4) {
                        $del_stmt4->bind_param("i", $student_id);
                        if ($del_stmt4->execute()) {
                            $del_stmt4->close();
                            mysqli_query($conn, "COMMIT");
                            header('Location: manage_students.php?success=deleted');
                            exit();
                        } else {
                            $del_stmt4->close();
                            mysqli_query($conn, "ROLLBACK");
                            $delete_error = "Error deleting student: " . $conn->error;
                        }
                    } else {
                        mysqli_query($conn, "ROLLBACK");
                        $delete_error = "Error preparing statement: " . $conn->error;
                    }
                } catch (Exception $e) {
                    mysqli_query($conn, "ROLLBACK");
                    $delete_error = "Error deleting student: " . $e->getMessage();
                }
            } else {
                $delete_error = "Student not found";
            }
        } else {
            $delete_error = "Error preparing statement: " . $conn->error;
        }
    }
}

// Pagination setup
$per_page = 10;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $per_page;

// Fetch all students with parent names
$students = null;
$total_students = 0;
if ($conn) {
    $student_name_col = get_name_column($conn, 'students') ?: 'full_name';
    
    // Get total count
    $count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
    $count_row = mysqli_fetch_assoc($count_res);
    $total_students = intval($count_row['total'] ?? 0);
    $total_pages = max(1, ceil($total_students / $per_page));
    $current_page = min($current_page, $total_pages);
    $offset = ($current_page - 1) * $per_page;
    
    $students = mysqli_query($conn, "SELECT s.*, p.name as parent_name, s.`" . $student_name_col . "` AS student_name FROM students s LEFT JOIN parents p ON s.parent_id = p.parent_id ORDER BY s.`" . $student_name_col . "` LIMIT $per_page OFFSET $offset");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students</title>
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        background: #f8f9ff;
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
    
    .search-box {
        background: white;
        padding: 20px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        display: flex;
        gap: 15px;
        align-items: center;
    }
    
    .search-box input {
        flex: 1;
        max-width: 400px;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .no-results {
        text-align: center;
        color: #999;
        padding: 40px 20px;
        font-style: italic;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .container {
            padding: 20px;
        }
        
        .header {
            flex-direction: column;
            gap: 10px;
        }
        
        h1 {
            font-size: 24px;
        }
        
        .search-box {
            flex-direction: column;
            gap: 10px;
            padding: 15px 20px;
            align-items: flex-start;
        }
        
        .search-box input {
            width: 100%;
            max-width: 100%;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .action-btns {
            flex-direction: vertical;
        }
        
        table {
            font-size: 12px;
        }
        
        table th, table td {
            padding: 8px;
        }
    }
    
    @media (max-width: 480px) {
        .container {
            padding: 15px;
        }
        
        h1 {
            font-size: 20px;
        }
        
        h2 {
            font-size: 16px;
        }
        
        .search-box {
            flex-direction: column;
            gap: 8px;
            padding: 10px 15px;
        }
        
        .search-box span {
            font-size: 12px;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px;
            font-size: 14px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        input[type="text"], input[type="password"], input[type="number"], select {
            font-size: 14px;
        }
        
        .btn, button, .btn-delete, .btn-edit {
            width: 100%;
            padding: 8px 10px;
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .action-btns {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        table {
            font-size: 11px;
            overflow-x: auto;
            display: block;
        }
        
        table th, table td {
            padding: 6px;
        }
        
        .pagination-controls {
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .pagination-controls a {
            padding: 6px 10px;
            font-size: 12px;
        }
    }
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>👥 Manage Students</h1>
        <a href="dashboard.php">← Back</a>
    </div>
    
    <?php if (isset($_GET['success'])) { ?>
        <div class="success-msg">✓ Student operation completed successfully!</div>
    <?php } ?>
    
    <?php if (isset($delete_error)) { ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #f5c6cb;"><?php echo $delete_error; ?></div>
    <?php } ?>
    
    <div class="form-section">
        <h2>➕ Add New Student</h2>
        <form method="POST" action="save_student.php">
            <div class="form-grid">
                <div class="form-group">
                    <label>Admission No *</label>
                    <input type="text" name="adm_no" required>
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Class *</label>
                    <input type="text" name="class" required>
                </div>
                <div class="form-group">
                    <label>Stream</label>
                    <input type="text" name="stream">
                </div>
                <div class="form-group">
                    <label>Parent ID</label>
                    <input type="number" name="parent_id">
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                    <small style="color: #666; margin-top: 5px; display: block;">Requirements: 8+ chars, 1 uppercase, 1 number</small>
                </div>
            </div>
            <button type="submit" class="btn-submit">💾 Save Student</button>
        </form>
    </div>
    
    <div class="search-box">
        <span style="color: #333; font-weight: 600;">🔍 Search:</span>
        <input type="text" id="searchInput" placeholder="Search by name, admission no, or class..." onkeyup="filterTable()">
    </div>
    
    <div class="table-section">
        <h2>📋 All Students</h2>
        <div class="table-wrapper" id="tableContainer">
            <table>
                <thead>
                    <tr>
                        <th>Admission No</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Stream</th>
                        <th>Parent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($students && mysqli_num_rows($students) > 0) {
                        while ($row = mysqli_fetch_assoc($students)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['adm_no']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['student_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                            echo "<td>" . htmlspecialchars($row['class']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['stream'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($row['parent_name'] ?? 'N/A') . "</td>";
                            echo "<td><div class='action-btns'><button class='btn-reset' onclick=\"if(confirm('Reset password for this student?')) window.location='reset_password.php?type=student&id=" . htmlspecialchars($row['adm_no']) . "'\">🔑 Reset PW</button><button class='btn-delete' onclick=\"if(confirm('Delete this student?')) window.location='manage_students.php?delete=" . htmlspecialchars($row['adm_no']) . "'\">🗑️ Delete</button></div></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr class='no-data-row'><td colspan='6' class='empty-msg'>No students found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div id="noResults" class="no-results" style="display:none;">No students match your search</div>
        </div>
        
        <?php if ($total_students > $per_page) { ?>
        <div style="margin-top: 25px; display: flex; justify-content: center; align-items: center; gap: 10px;">
            <?php if ($current_page > 1) { ?>
                <a href="manage_students.php?page=1" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">« First</a>
                <a href="manage_students.php?page=<?php echo $current_page - 1; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">‹ Prev</a>
            <?php } ?>
            
            <span style="color: #333; font-weight: 600; margin: 0 15px;">Page <?php echo $current_page; ?> of <?php echo $total_pages; ?> (<?php echo $total_students; ?> total)</span>
            
            <?php if ($current_page < $total_pages) { ?>
                <a href="manage_students.php?page=<?php echo $current_page + 1; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">Next ›</a>
                <a href="manage_students.php?page=<?php echo $total_pages; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">Last »</a>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</div>

<script>
function filterTable() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const tableRows = document.querySelectorAll('table tbody tr:not(.no-data-row)');
    let visibleCount = 0;
    
    tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchInput)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('noResults').style.display = visibleCount === 0 ? 'block' : 'none';
}

function validateForm() {
    const admNo = document.querySelector('input[name="adm_no"]').value.trim();
    const fullName = document.querySelector('input[name="full_name"]').value.trim();
    const cls = document.querySelector('input[name="class"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    
    if (!admNo) { alert('Admission number is required'); return false; }
    if (!fullName) { alert('Full name is required'); return false; }
    if (!cls) { alert('Class is required'); return false; }
    if (!password) { alert('Password is required'); return false; }
    if (password.length < 8) { alert('Password must be at least 8 characters'); return false; }
    if (!/[A-Z]/.test(password)) { alert('Password must contain at least one uppercase letter'); return false; }
    if (!/[0-9]/.test(password)) { alert('Password must contain at least one number'); return false; }
    return true;
}

document.querySelector('form[action="save_student.php"]').onsubmit = validateForm;
</script>

</body>
</html>