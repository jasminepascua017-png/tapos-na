<?php
session_start();
require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $report = trim($_POST['report'] ?? '');

    if ($report === "") {
        echo "empty";
        exit;
    }

    // ✅ Use logged in user ID
    $user_id = $_SESSION['user_id'] ?? 0;

    // ✅ Insert timestamp automatically
    $stmt = $conn->prepare("
        INSERT INTO reports (user_id, report_text, date_submitted)
        VALUES (?, ?, NOW())
    ");
    $stmt->bind_param("is", $user_id, $report);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "db_error";
    }

    $stmt->close();
    $conn->close();
}
?>