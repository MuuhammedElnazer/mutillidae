<?php
// Negative test - escaping before echo should NOT trigger XSS rule
$msg = $_POST['feedback'];
echo "<p>Message: " . htmlspecialchars($msg, ENT_QUOTES) . "</p>";
?>