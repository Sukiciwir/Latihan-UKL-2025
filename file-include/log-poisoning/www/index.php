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
echo "<h1>Selamat datang di website sekolah!</h1>";
echo "<p>User-Agent kamu: <code>" . htmlspecialchars($_SERVER['HTTP_USER_AGENT']) . "</code></p>";
echo "<a href='admin/'>Admin Panel</a>";
echo "</div>";
?>
</body>
</html>