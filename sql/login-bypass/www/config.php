<?php
$host = 'db';
$user = 'webuser';
$pass = 'webpass123';
$db   = 'ukl2025';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

session_start();
?>