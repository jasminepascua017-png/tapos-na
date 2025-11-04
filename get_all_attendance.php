<?php
require_once 'connection.php';

// Para sa all attendance
$stmt = $conn->prepare("
  SELECT 
    a.id,
    u.username AS employee_name,
    a.status,
    a.date,
    a.approved
  FROM attendance a
  JOIN users u ON a.user_id = u.id
  ORDER BY a.date DESC
");

$stmt->execute();
$result = $stmt->get_result();
$records = $result->fetch_all(MYSQLI_ASSOC);

// Return JSON
header('Content-Type: application/json');
echo json_encode($records);
?>