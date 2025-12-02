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
    <header class="page-header">
        <h1>📋 Log Viewer</h1>
        <p>Alat untuk melihat log server</p>
    </header>
    <div class="error-box">
        <p style="color: #d63384;">❌ File tidak ada!</p>
        <a href="?file=access.log">🔄 Kembali ke access.log</a>
    </div>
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
    <header class="page-header">
        <h1>📋 Log Viewer</h1>
        <p>Alat untuk melihat log server</p>
    </header>

    <div class="log-info">
        <p><strong>File saat ini:</strong> <code>' . htmlspecialchars($file) . '</code></p>
        <a href="?file=access.log">🔄 Lihat access.log</a>
    </div>

    <div class="log-content">
        <pre>' . htmlspecialchars(file_get_contents($path)) . '</pre>
    </div>
    <!-- ← DI SINI PHP DI EKSEKUSI KALAU ADA DI LOG! -->
</div>
</body>
</html>