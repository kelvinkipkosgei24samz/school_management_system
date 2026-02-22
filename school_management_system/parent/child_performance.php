<?php
include "../header.php";
if (!isset($_SESSION['parent'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$parent_id = $_SESSION['parent_id'];

// Get all children of this parent
$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$children = mysqli_query($conn, "SELECT student_id, s.`" . $student_name_col . "` AS student_name FROM students s WHERE parent_id = $parent_id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Child Performance</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .child-selector {
        margin-bottom: 30px;
    }
    .child-selector label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: bold;
    }
    .child-selector select {
        width: 100%;
        padding: 10px;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 14px;
    }
    .child-selector select:focus {
        outline: none;
        border-color: #667eea;
    }
    .performance-cards {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    .performance-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .performance-card h3 {
        margin: 0 0 15px 0;
        font-size: 14px;
        opacity: 0.9;
    }
    .performance-value {
        font-size: 36px;
        font-weight: bold;
        margin: 0;
    }
    .performance-detail {
        font-size: 12px;
        opacity: 0.8;
        margin-top: 10px;
    }
    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .results-table thead {
        background-color: #f5f5f5;
    }
    .results-table th {
        padding: 12px;
        text-align: left;
        color: #333;
        font-weight: bold;
        border-bottom: 2px solid #667eea;
    }
    .results-table td {
        padding: 12px;
        border-bottom: 1px solid #e0e0e0;
    }
    .results-table tbody tr:hover {
        background-color: #f9f9f9;
    }
    .no-data {
        text-align: center;
        color: #999;
        padding: 30px 0;
        font-style: italic;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container">
    <h1>📊 Child's Academic Performance</h1>
    
    <div class="child-selector">
        <label for="student_select">Select Child:</label>
        <select id="student_select" onchange="updatePerformance()">
            <option value="">-- Select a child --</option>
            <?php 
            if ($children) {
                while ($child = mysqli_fetch_assoc($children)) {
                    echo "<option value='" . $child['student_id'] . "'>" . htmlspecialchars($child['student_name'] ?? ($child['full_name'] ?? ($child['name'] ?? 'Student'))) . "</option>";
                }
            }
            ?>
        </select>
    </div>
    
    <div id="performance-content">
        <div class="no-data">Please select a child to view performance analytics</div>
    </div>
</div>

<script>
function updatePerformance() {
    const studentId = document.getElementById('student_select').value;
    if (!studentId) {
        document.getElementById('performance-content').innerHTML = '<div class="no-data">Please select a child to view performance analytics</div>';
        return;
    }
    
    fetch(`get_child_performance.php?student_id=${studentId}`)
        .then(response => {
            return response.json().then(json => {
                if (!response.ok) throw new Error(json.error || 'Server error');
                return json;
            }).catch(err => {
                // if JSON parsing failed or server returned non-json
                throw err;
            });
        })
        .then(data => {
            if (data.error) {
                document.getElementById('performance-content').innerHTML = `<div class="no-data">${data.error}</div>`;
                return;
            }
            let html = '<div class="performance-cards">';
            html += `<div class="performance-card">
                        <h3>Average Score</h3>
                        <p class="performance-value">${data.average}</p>
                        <p class="performance-detail">Out of 100</p>
                    </div>`;
            html += `<div class="performance-card">
                        <h3>Total Tests</h3>
                        <p class="performance-value">${data.total_tests}</p>
                        <p class="performance-detail">Completed</p>
                    </div>`;
            html += `<div class="performance-card">
                        <h3>Attendance</h3>
                        <p class="performance-value">${data.attendance}%</p>
                        <p class="performance-detail">Present</p>
                    </div>`;
            html += '</div>';
            
            if (data.results && data.results.length > 0) {
                html += '<h3 style="margin-top: 30px; margin-bottom: 15px;">Recent Test Results</h3>';
                html += '<table class="results-table"><thead><tr><th>Test</th><th>Subject</th><th>Score</th><th>Date</th></tr></thead><tbody>';
                data.results.forEach(result => {
                    html += `<tr><td>${result.test_name}</td><td>${result.subject}</td><td><strong>${result.score}</strong></td><td>${result.date}</td></tr>`;
                });
                html += '</tbody></table>';
            } else {
                html += '<div class="no-data" style="margin-top: 30px;">No test results available</div>';
            }
            
            document.getElementById('performance-content').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('performance-content').innerHTML = '<div class="no-data">Error loading performance data</div>';
        });
}
</script>
</body>
</html>
<?php include "../footer.php"; ?>
