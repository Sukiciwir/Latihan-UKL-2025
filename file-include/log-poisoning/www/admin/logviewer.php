<?php
session_start();
if (!($_SESSION['admin'] ?? false)) die('Forbidden');

$file = $_GET['file'] ?? 'access.log';
$path = "../logs/$file";

if (strpos($file, '..') !== false || !file_exists($path)) {
    die('<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Viewer</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Log Viewer</h2>
    <p style="color: #d63384;">File tidak ada!</p>
    <a href="?file=access.log">Kembali ke access.log</a>
</div>
</body>
</html>');
}

// VULN LFI → langsung include log!
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Viewer</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Log Viewer</h2>
    <pre><?php include($path); ?></pre>
    <!-- ← DI SINI PHP DI EKSEKUSI KALAU ADA DI LOG! -->
    <br><a href="?file=access.log">Lihat access.log</a>
</div>
</body>
</html>