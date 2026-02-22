<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

// Show errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $present_students = isset($_POST['present_students']) ? $_POST['present_students'] : [];
    $notify_parents = isset($_POST['sms_notify']) && $_POST['sms_notify'];
    
    if ($conn) {
        // Prepare statements for reuse
        $check_stmt = $conn->prepare("SELECT attendance_id FROM attendance WHERE student_id = ? AND date = ?");
        $update_stmt = $conn->prepare("UPDATE attendance SET status = ? WHERE student_id = ? AND date = ?");
        $insert_stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
        
        // Get all students
        $all_students = mysqli_query($conn, "SELECT student_id FROM students");
        
        if (!$all_students) {
            echo "Error fetching students: " . mysqli_error($conn);
            exit();
        }
        
        // Mark all students as absent first, then update those who are present
        while ($row = mysqli_fetch_assoc($all_students)) {
            $student_id = intval($row['student_id']);
            $status = in_array($student_id, $present_students) ? 'Present' : 'Absent';
            
            // Check if record exists
            if ($check_stmt) {
                $check_stmt->bind_param("is", $student_id, $date);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                $exists = $result->num_rows > 0;
            } else {
                $exists = false;
            }
            
            if ($exists) {
                // Update existing record
                if ($update_stmt) {
                    $update_stmt->bind_param("sis", $status, $student_id, $date);
                    if (!$update_stmt->execute()) {
                        echo "Error updating attendance: " . $update_stmt->error;
                        exit();
                    }
                }
            } else {
                // Insert new record
                if ($insert_stmt) {
                    $insert_stmt->bind_param("iss", $student_id, $date, $status);
                    if (!$insert_stmt->execute()) {
                        echo "Error inserting attendance: " . $insert_stmt->error;
                        exit();
                    }
                }
            }
        }
        
        // Close prepared statements
        if ($check_stmt) $check_stmt->close();
        if ($update_stmt) $update_stmt->close();
        if ($insert_stmt) $insert_stmt->close();
        
        // after processing, optionally send SMS
        if ($notify_parents && !empty($present_students)) {
            // fetch parent phones for present students
            $ids = implode(',', array_map('intval', $present_students));
            $res2 = mysqli_query($conn, "SELECT p.phone FROM parents p JOIN students s ON p.parent_id=s.parent_id WHERE s.student_id IN ($ids) AND p.phone <> ''");
            if ($res2) {
                while ($row = mysqli_fetch_assoc($res2)) {
                    send_sms($row['phone'], "Your child was marked present on $date.");
                }
            }
        }

        header('Location: mark_attendance.php?success=1');
    } else {
        header('Location: mark_attendance.php?error=1');
    }
} else {
    header('Location: mark_attendance.php');
}
?>
}
?>
