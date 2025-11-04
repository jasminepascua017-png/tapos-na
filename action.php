<?php
require_once 'connection.php';

if (isset($_POST['approve'])) {
    $id = $_POST['id'];
    $sql = "UPDATE attendance SET approved = 1 WHERE id = '$id'";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM attendance WHERE id = '$id'";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}
?>