<?php
header('Content-Type: application/json');
require_once 'connection.php'; // ✅ Correct DB conn file

// ✅ Read POST values
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$status  = isset($_POST['status']) ? trim($_POST['status']) : '';
$date    = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');

// ✅ Debug Test (remove if working na)
if (!$user_id || !$status || !$date) {
    echo json_encode([
        "success" => false,
        "message" => "Missing fields",
        "debug" => [
            "user_id" => $user_id,
            "status" => $status,
            "date" => $date
        ]
    ]);
    exit;
}

// ✅ Optional flags
$onLeave = ($status === "On Leave") ? 1 : 0;
$absent  = ($status === "Absent") ? 1 : 0;

// ✅ Prevent duplicate record for same date + user
$chk = $conn->prepare("SELECT id FROM attendance WHERE user_id=? AND date=?");
$chk->bind_param("is", $user_id, $date);
$chk->execute();
$res = $chk->get_result();

if ($res && $res->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Already marked for this date"]);
    exit;
}

// ✅ Insert attendance record
$stmt = $conn->prepare(
    "INSERT INTO attendance (user_id, date, status, approved, on_leave, absent)
     VALUES (?, ?, ?, 0, ?, ?)"
);
$stmt->bind_param("issii", $user_id, $date, $status, $onLeave, $absent);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Attendance marked successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "DB Error: " . $conn->error]);
}
?>