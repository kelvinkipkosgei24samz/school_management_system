<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']);
    $marks = intval($_POST['marks']);
    $subject_id = intval($_POST['subject_id']);
    $notify_sms = isset($_POST['sms_notify']) && $_POST['sms_notify'];

    if ($conn) {
        // Use prepared statement for INSERT
        $stmt = $conn->prepare("INSERT INTO results (student_id, subject_id, score) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iii", $student_id, $subject_id, $marks);
            if ($stmt->execute()) {
                $stmt->close();
                if ($notify_sms) {
                    // look up parent's phone
                    $pstmt = $conn->prepare("SELECT p.phone FROM parents p JOIN students s ON p.parent_id=s.parent_id WHERE s.student_id = ?");
                    if ($pstmt) {
                        $pstmt->bind_param("i", $student_id);
                        $pstmt->execute();
                        $res = $pstmt->get_result();
                        if ($r = $res->fetch_assoc()) {
                            $phone = $r['phone'];
                            if ($phone) {
                                send_sms($phone, "Your child has a new result recorded: $marks/100.");
                            }
                        }
                        $pstmt->close();
                    }
                }
                header('Location: record_results.php?success=1');
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header('Location: record_results.php?error=1');
    }
} else {
    header('Location: record_results.php');
}
?>
