<?php
$servername = "fdb1034.awardspace.net";  // or whatever host is shown in panel
$username = "4699690_companydb";
$password = "09301253251@Kyo";
$dbname   = "4699690_companydb";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// echo "Connected successfully!"; // comment out this line

?>