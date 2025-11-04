<?php
session_start();
require_once 'connection.php';

// ✅ Check kung naka-login yung user
if (!isset($_SESSION['username'])) {
    echo "not_logged_in";
    exit;
}

// ✅ Get data from form
$username = $_SESSION['username'];
$report = trim($_POST['report'] ?? '');

if ($report === "") {
    echo "empty";
    exit;
}

// ✅ Insert the report with timestamp
$stmt = $conn->prepare("INSERT INTO reports (username, report_text, date_submitted) VALUES (?, ?, NOW())");
$stmt->bind_param("ss", $username, $report);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "db_error";
}

$stmt->close();
$conn->close();
?>
