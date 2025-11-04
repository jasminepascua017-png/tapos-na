<?php
require_once 'connection.php';
header('Content-Type: application/json');

$sql = "SELECT id, username FROM users WHERE role='employee' ORDER BY id ASC";
$result = $conn->query($sql);

$users = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $users[] = [
      "id" => $row['id'],
      "username" => $row['username']
    ];
  }
}

echo json_encode($users);
?>