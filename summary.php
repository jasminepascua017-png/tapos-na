<?php
// backend ng summary namin
header('Content-Type: application/json');
include 'db_connect.php';

$date = isset($_GET['date']) ? $_GET['date'] : '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)) {
  echo json_encode([]);
  exit;
}

$stmt = $conn->prepare("SELECT u.username, a.status, a.approved, a.on_leave, a.absent
                        FROM attendance a
                        JOIN users u ON u.id = a.user_id
                        WHERE a.date = ?");
$stmt->bind_param("s",$date);
$stmt->execute();
$res = $stmt->get_result();
$out = [];
while ($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>