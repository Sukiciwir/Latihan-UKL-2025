<?php
// Database connection for stored XSS challenge
// Using SQLite as per Dockerfile
$db = new PDO('sqlite:/data/guestbook.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>