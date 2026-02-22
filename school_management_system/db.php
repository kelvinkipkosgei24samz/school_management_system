<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// start session if not already started; this will also allow us to implement timeout logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// session timeout: 30 minutes (1800 seconds)
$timeout = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout) {
    // destroy session and redirect to login page with a hint
    session_unset();
    session_destroy();
    header('Location: index.php?timeout=1');
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "school_db";

$conn = null;
$db_error = null;

// Connect to database without try-catch (mysqli doesn't throw exceptions)
@$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    $db_error = "Database connection failed: " . mysqli_connect_error();
}

/**
 * Detect a name-like column for a table.
 * Returns the column name (e.g. 'full_name' or 'name') or null if none found.
 */
function get_name_column($conn, $table)
{
    $candidates = ['full_name', 'name'];
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `" . $table . "`");
    if ($res) {
        while ($col = mysqli_fetch_assoc($res)) {
            foreach ($candidates as $cand) {
                if ($col['Field'] === $cand) {
                    return $cand;
                }
            }
        }
    }
    return null;
}

// Simple SMS sender stub. Logs the message locally. Replace with real API integration.
function send_sms($phone, $message) {
    $entry = sprintf("%s [SMS to %s]: %s\n", date('Y-m-d H:i:s'), $phone, $message);
    file_put_contents(__DIR__ . '/sms_log.txt', $entry, FILE_APPEND);
    // return true if sent (always true for stub)
    return true;
}
?>