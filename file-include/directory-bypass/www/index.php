<?php
highlight_file(__FILE__);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directory Bypass Challenge</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

if (!isset($_GET['file'])) {
    die("<h2>Pilih file yang ingin dilihat:</h2>
         <ul>
           <li><a href='?file=welcome.txt'>welcome.txt</a></li>
           <li><a href='?file=report.pdf'>report.pdf</a></li>
           <li><a href='?file=secret.jpg'>secret.jpg</a></li>
         </ul>");
}

$file = $_GET['file'];

// BLACKLIST FILTER (bisa dibypass semua!)
$blocked = ['..', './', '/etc/', '/proc/', 'flag', 'passwd', '://'];
foreach ($blocked as $bad) {
    if (strpos($file, $bad) !== false) {
        die("<h3 style='color:red'>Akses dilarang! Mengandung kata terlarang.</h3>");
    }
}

// Masih LFI karena langsung include tanpa realpath()
$path = "files/" . $file;

if (file_exists($path)) {
    echo "<h2>Isi file: <code>$file</code></h2><pre style='background:#f1f3f5;padding:20px;border-radius:10px'>";
    readfile($path);
    echo "</pre>";
} else {
    echo "<p style='color:#d63384'>File tidak ditemukan.</p>";
}
?>
</body>
</html>