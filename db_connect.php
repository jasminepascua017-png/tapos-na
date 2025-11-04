<?php
$servername = "fdb1034.awardspace.net";  // Database host shown in AwardSpace panel
$username = "4699690_companydb";         // Your AwardSpace DB username
$password = "09301253251@Kyo";           // Your AwardSpace DB password
$database = "4699690_companydb";         // Your AwardSpace DB name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>