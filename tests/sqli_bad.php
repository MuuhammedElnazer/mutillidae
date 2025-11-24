<?php
// Positive test - should trigger SQLi rule
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id='" . $id . "'";
$res = mysqli_query($conn, $query);
?>