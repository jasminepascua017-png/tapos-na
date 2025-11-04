<?php
require_once 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM attendance WHERE id='$id'");
    $row = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $date = $_POST['date'];
    $conn->query("UPDATE attendance SET status='$status', date='$date' WHERE id='$id'");
    header("Location: index.php");
    exit;
}
?>

<form method="POST">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  <label>Status:</label>
  <select name="status" required>
    <option value="Present" <?php if ($row['status']=='Present') echo 'selected'; ?>>Present</option>
    <option value="Absent" <?php if ($row['status']=='Absent') echo 'selected'; ?>>Absent</option>
    <option value="On Leave" <?php if ($row['status']=='On Leave') echo 'selected'; ?>>On Leave</option>
  </select>

  <label>Date:</label>
  <input type="date" name="date" value="<?php echo $row['date']; ?>" required>
  
  <button type="submit">Save Changes</button>
</form>