<?php
require_once 'connection.php';

header('Content-Type: application/json');

// ✅ Fetch reports with username and date
$query = "
    SELECT 
        id,
        username,
        report_text,
        date_submitted
    FROM reports
    ORDER BY id DESC
";

$result = $conn->query($query);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'report_text' => $row['report_text'],
            'date_submitted' => $row['date_submitted']
        ];
    }
}

// ✅ Output JSON for your admin panel
echo json_encode($data, JSON_PRETTY_PRINT);

$conn->close();
?>

