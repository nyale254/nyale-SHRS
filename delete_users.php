<?php
include '../connect.php';

$id = $_GET['id'];
$sql = "DELETE FROM users WHERE id=$id";
mysqli_query($conn, $sql);
header("Location: manage_users.php");
exit();
?>
