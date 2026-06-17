<?php
session_start();
echo "Session ID: " . session_id() . "<br>";
echo "Test value: " . ($_SESSION['test'] ?? 'Not found') . "<br>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>