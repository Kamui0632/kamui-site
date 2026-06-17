<?php
if (session_status() == PHP_SESSION_NONE) session_start();
$l = $_GET['l'] ?? 'mn';
$_SESSION['lang'] = in_array($l, ['mn', 'en']) ? $l : 'mn';
$from = $_SERVER['HTTP_REFERER'] ?? '/watch/index.php';
header('Location: ' . $from);
exit;
