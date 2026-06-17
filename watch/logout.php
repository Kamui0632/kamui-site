<?php
if (session_status() == PHP_SESSION_NONE) session_start();
unset($_SESSION['user_id'], $_SESSION['user_name']);
session_destroy();
header('Location: /watch/index.php');
exit;
?>