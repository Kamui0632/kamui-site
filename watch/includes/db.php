<?php
$mysqli = new mysqli("localhost", "root", "", "watch_shop");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}