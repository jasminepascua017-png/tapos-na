<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: 0");
require_once 'connection.php';

$sql = "SELECT id, username FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 50px auto;
      background-color: white;
    }
    th, td {
      border: 1px solid #333;
      padding: 8px 12px;
      text-align: center;
    }
    th {
      background-color: #00bcd4; 
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    tr:hover {
      background-color: #ddd;
    }
    h1 {
      text-align: center;
      margin-top: 30px;
      color: #333;
    }
  </style>
</head>
<body>
  <h1>Registered Users</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Username</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['username']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No users found.</td></tr>";
    }

    $conn->close();
    ?>
  </table>
</body>
</html>