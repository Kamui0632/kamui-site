<?php
session_start();
$_SESSION['test'] = 'Working!';
echo "Session ID: " . session_id() . "<br>";
echo "Session save path: " . session_save_path() . "<br>";
echo "Test value: " . $_SESSION['test'] . "<br>";
echo "<a href='test_session2.php'>Дараагийн хуудас руу</a>";
?>