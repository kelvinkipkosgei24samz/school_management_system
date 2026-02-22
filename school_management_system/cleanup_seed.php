<?php
include "db.php";

// remove students whose admission numbers match the seed
mysqli_query($conn, "DELETE FROM students WHERE adm_no BETWEEN 2001 AND 2010");
// remove teachers whose tsc numbers match
mysqli_query($conn, "DELETE FROM teachers WHERE tsc_no BETWEEN 1001 AND 1010");
// remove parents added by seeder (using example.com domain)
mysqli_query($conn, "DELETE FROM parents WHERE email LIKE '%@example.com'");
// subjects that were inserted by seeder
$subjects = ['Math','English','Science','History','Art'];
// delete related results first to avoid FK violations
$subjectList = "'" . implode("','", $subjects) . "'";
mysqli_query($conn, "DELETE r FROM results r
    JOIN subjects s ON r.subject_id = s.subject_id
    WHERE s.subject_name IN ($subjectList)");
// now safe to delete the subjects themselves
foreach ($subjects as $s) {
    mysqli_query($conn, "DELETE FROM subjects WHERE subject_name='$s'");
}
// clean up dependent rows for students
mysqli_query($conn, "DELETE FROM attendance WHERE student_id NOT IN (SELECT student_id FROM students)");
mysqli_query($conn, "DELETE FROM results WHERE student_id NOT IN (SELECT student_id FROM students)");
mysqli_query($conn, "DELETE FROM comments WHERE student_id NOT IN (SELECT student_id FROM students)");

echo "Seed data cleaned up.\n";
?>