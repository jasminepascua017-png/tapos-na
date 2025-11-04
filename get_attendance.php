<?php
header('Content-Type: application/json');
include 'db_connect.php';

// Kunin lahat ng attendance records kasama ang username ng user
$sql = "SELECT a.id, u.username, a.date, a.status, a.approved, a.on_leave, a.absent 
        FROM attendance a 
        JOIN users u ON a.user_id = u.id
        ORDER BY a.date DESC";

$result = $conn->query($sql);

$attendance = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $attendance[] = $row;
    }
}

echo json_encode($attendance);
?>