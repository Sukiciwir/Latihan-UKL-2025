<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
// Halaman biasa biar User-Agent tercatat di access.log
echo "<div class='container'>";
echo "<header class='page-header'>";
echo "<h1>🏫 Selamat datang di website sekolah!</h1>";
echo "<p>Halaman ini mencatat User-Agent kamu ke log server</p>";
echo "</header>";

echo "<div class='content-box'>";
echo "<h2>Informasi Browser</h2>";
echo "<p><strong>User-Agent kamu:</strong> <code>" . htmlspecialchars($_SERVER['HTTP_USER_AGENT']) . "</code></p>";
echo "</div>";

echo "<div class='admin-link'>";
echo "<a href='admin/'>🔐 Admin Panel</a>";
echo "</div>";
echo "</div>";
?>
</body>
</html>