<?php
// Positive test - should trigger XSS rule
$msg = $_POST['feedback'];
echo "<p>Message: " . $msg . "</p>";
?>