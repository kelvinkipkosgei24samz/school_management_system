<?php
include 'db.php';
header('Content-Type: text/plain');
if (!$conn) { echo "No DB connection: ".mysqli_connect_error(); exit; }
$tables = ['students','parents','teachers','results','subjects'];
foreach ($tables as $t) {
    echo "Table: $t\n";
    $res = mysqli_query($conn, "SHOW COLUMNS FROM $t");
    if (!$res) { echo "  Error: ".mysqli_error($conn)."\n\n"; continue; }
    while ($row = mysqli_fetch_assoc($res)) {
        echo "  {$row['Field']} ({$row['Type']})".($row['Key']?" key={$row['Key']}":"")."\n";
    }
    echo "\n";
}
?>