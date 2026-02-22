<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

// Show errors during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../db.php";

// detect teacher name column
$teacher_name_col = get_name_column($conn, 'teachers') ?: 'full_name';

// Handle delete
if (isset($_GET['delete'])) {
    $tsc_no = mysqli_real_escape_string($conn, $_GET['delete']);
    if ($conn) {
        // First, get the teacher_id from tsc_no
        $teacher_query = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE tsc_no='$tsc_no'");
        $teacher_row = mysqli_fetch_assoc($teacher_query);
        
        if ($teacher_row) {
            $teacher_id = $teacher_row['teacher_id'];
            
            // Delete all subjects assigned to this teacher first
            mysqli_query($conn, "DELETE FROM subjects WHERE teacher_id=$teacher_id");
            
            // Then delete the teacher
            if (mysqli_query($conn, "DELETE FROM teachers WHERE tsc_no='$tsc_no'")) {
                header('Location: manage_teachers.php?success=deleted');
                exit();
            } else {
                $delete_error = "Error deleting teacher: " . mysqli_error($conn);
            }
        } else {
            $delete_error = "Teacher not found";
        }
    }
}

// Pagination setup
$per_page = 10;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $per_page;

// Get total count
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM teachers");
$count_row = mysqli_fetch_assoc($count_res);
$total_teachers = intval($count_row['total'] ?? 0);
$total_pages = max(1, ceil($total_teachers / $per_page));
$current_page = min($current_page, $total_pages);
$offset = ($current_page - 1) * $per_page;

// Fetch all teachers using detected name column
$teachers = mysqli_query($conn, "SELECT *, `" . $teacher_name_col . "` AS teacher_name FROM teachers ORDER BY `" . $teacher_name_col . "` LIMIT $per_page OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Teachers</title>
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
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
        background: #f0f8ff;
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
        <h1>👨‍🏫 Manage Teachers</h1>
        <a href="dashboard.php">← Back</a>
    </div>
    
    <?php if (isset($_GET['success'])) { ?>
        <div class="success-msg">✓ Teacher operation completed successfully!</div>
    <?php } ?>
    
    <?php if (isset($delete_error)) { ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #f5c6cb;"><?php echo $delete_error; ?></div>
    <?php } ?>
    
    <div class="form-section">
        <h2>➕ Add New Teacher</h2>
        <form method="POST" action="save_teacher.php">
            <div class="form-grid">
                <div class="form-group">
                    <label>TSC No *</label>
                    <input type="text" name="tsc_no" required>
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" name="subject" required>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="text" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                    <small style="color: #666; margin-top: 5px; display: block;">Requirements: 8+ chars, 1 uppercase, 1 number</small>
                </div>
            </div>
            <button type="submit" class="btn-submit">💾 Save Teacher</button>
        </form>
    </div>
    
    <div class="search-box">
        <span style="color: #333; font-weight: 600;">🔍 Search:</span>
        <input type="text" id="searchInput" placeholder="Search by name or TSC number..." onkeyup="filterTable()">
    </div>
    
    <div class="table-section">
        <h2>📋 All Teachers</h2>
        <div class="table-wrapper" id="tableContainer">
            <table>
                <thead>
                    <tr>
                        <th>TSC No</th>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($teachers && mysqli_num_rows($teachers) > 0) {
                        while ($row = mysqli_fetch_assoc($teachers)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['tsc_no']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['teacher_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                            echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td><div class='action-btns'><button class='btn-reset' onclick=\"if(confirm('Reset password for this teacher?')) window.location='reset_password.php?type=teacher&id=" . htmlspecialchars($row['tsc_no']) . "'\">🔑 Reset PW</button><button class='btn-delete' onclick=\"if(confirm('Delete this teacher?')) window.location='manage_teachers.php?delete=" . htmlspecialchars($row['tsc_no']) . "'\">🗑️ Delete</button></div></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr class='no-data-row'><td colspan='5' class='empty-msg'>No teachers found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div id="noResults" class="no-results" style="display:none;">No teachers match your search</div>
        </div>
        
        <?php if ($total_teachers > $per_page) { ?>
        <div style="margin-top: 25px; display: flex; justify-content: center; align-items: center; gap: 10px;">
            <?php if ($current_page > 1) { ?>
                <a href="manage_teachers.php?page=1" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">« First</a>
                <a href="manage_teachers.php?page=<?php echo $current_page - 1; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">‹ Prev</a>
            <?php } ?>
            
            <span style="color: #333; font-weight: 600; margin: 0 15px;">Page <?php echo $current_page; ?> of <?php echo $total_pages; ?> (<?php echo $total_teachers; ?> total)</span>
            
            <?php if ($current_page < $total_pages) { ?>
                <a href="manage_teachers.php?page=<?php echo $current_page + 1; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">Next ›</a>
                <a href="manage_teachers.php?page=<?php echo $total_pages; ?>" style="padding: 8px 12px; background: #667eea; color: white; border-radius: 5px; text-decoration: none;">Last »</a>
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
    const tscNo = document.querySelector('input[name="tsc_no"]').value.trim();
    const fullName = document.querySelector('input[name="full_name"]').value.trim();
    const subject = document.querySelector('input[name="subject"]').value.trim();
    const phone = document.querySelector('input[name="phone"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    
    if (!tscNo) { alert('TSC number is required'); return false; }
    if (!fullName) { alert('Full name is required'); return false; }
    if (!subject) { alert('Subject is required'); return false; }
    if (!phone) { alert('Phone is required'); return false; }
    if (!password) { alert('Password is required'); return false; }
    if (password.length < 8) { alert('Password must be at least 8 characters'); return false; }
    if (!/[A-Z]/.test(password)) { alert('Password must contain at least one uppercase letter'); return false; }
    if (!/[0-9]/.test(password)) { alert('Password must contain at least one number'); return false; }
    return true;
}

document.querySelector('form[action="save_teacher.php"]').onsubmit = validateForm;
</script>

</body>
</html>