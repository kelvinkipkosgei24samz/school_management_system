<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['parent'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}
include '../db.php';

$parent_id = isset($_SESSION['parent_id']) ? intval($_SESSION['parent_id']) : 0;
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection error']);
    exit();
}

// Verify the student belongs to this parent
$verify = mysqli_query($conn, "SELECT student_id FROM students WHERE student_id = " . intval($student_id) . " AND parent_id = " . intval($parent_id));
if (!$verify || mysqli_num_rows($verify) == 0) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized access to this student']);
    exit();
}

// Get average score
$avg_query = mysqli_query($conn, "SELECT AVG(score) as avg_score FROM results WHERE student_id = " . intval($student_id));
$avg_row = $avg_query ? mysqli_fetch_assoc($avg_query) : null;
$average = round($avg_row['avg_score'] ?? 0, 2);

// Get total tests
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM results WHERE student_id = " . intval($student_id));
$total_row = $total_query ? mysqli_fetch_assoc($total_query) : null;
$total_tests = intval($total_row['total'] ?? 0);

// Get attendance percentage
$attendance_query = mysqli_query($conn, "SELECT COUNT(*) as present FROM attendance WHERE student_id = " . intval($student_id) . " AND LOWER(status) = 'present'");
$present_row = $attendance_query ? mysqli_fetch_assoc($attendance_query) : null;
$total_attendance = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE student_id = " . intval($student_id));
$total_att_row = $total_attendance ? mysqli_fetch_assoc($total_attendance) : null;
$attendance = (intval($total_att_row['total'] ?? 0) > 0) ? round((intval($present_row['present'] ?? 0) / intval($total_att_row['total'])) * 100, 1) : 0;

// Get recent results
$results_query = mysqli_query($conn, "SELECT r.score, r.date_entered, r.date AS date_alt, r.created_at, s.subject_name FROM results r JOIN subjects s ON r.subject_id = s.subject_id WHERE r.student_id = " . intval($student_id) . " ORDER BY COALESCE(r.date_entered, r.date, r.created_at) DESC LIMIT 10");
$results = [];
if ($results_query) {
    while ($result = mysqli_fetch_assoc($results_query)) {
        $date_raw = $result['date_entered'] ?? $result['date_alt'] ?? $result['created_at'] ?? null;
        $formatted_date = $date_raw ? date('M d, Y', strtotime($date_raw)) : '';
        $results[] = [
            'test_name' => 'Test',
            'subject' => $result['subject_name'] ?? 'Subject',
            'score' => $result['score'] ?? 0,
            'date' => $formatted_date
        ];
    }
}

echo json_encode([
    'average' => $average,
    'total_tests' => $total_tests,
    'attendance' => $attendance,
    'results' => $results
]);
exit();
?>
