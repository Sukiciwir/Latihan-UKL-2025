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
<div class="container">
    <header class="page-header">
        <h1>📁 Directory Bypass Challenge</h1>
        <p>Challenge ini memiliki kerentanan Local File Inclusion (LFI) dengan mekanisme blacklist yang bisa dibypass</p>
    </header>

    <?php
    if (!isset($_GET['file'])) {
        echo "<div class='file-selector'>
                <h2>Pilih file yang ingin dilihat:</h2>
                <ul class='file-list'>
                  <li><a href='?file=welcome.txt' class='file-link'>📄 welcome.txt</a></li>
                  <li><a href='?file=report.pdf' class='file-link'>📄 report.pdf</a></li>
                  <li><a href='?file=secret.jpg' class='file-link'>📷 secret.jpg</a></li>
                </ul>
              </div>";

        echo "<div class='info-box'>
                <h3>💡 Info Challenge:</h3>
                <p>Challenge ini memiliki kerentanan Directory Traversal dan Local File Inclusion (LFI).
                Filter blacklist saat ini memblokir karakter seperti <code>..</code>, <code>./</code>, <code>/etc/</code>, dll.
                Namun, mekanisme ini bisa dibypass. Coba gunakan teknik seperti double encoding, karakter null, atau filter bypass lainnya.</p>
                <p>Flag ada di <code>/secrets/flag.txt</code></p>
              </div>";
    } else {
        $file = $_GET['file'];

        // BLACKLIST FILTER (bisa dibypass semua!)
        $blocked = ['..', './', '/etc/', '/proc/', 'flag', 'passwd', '://'];
        foreach ($blocked as $bad) {
            if (strpos($file, $bad) !== false) {
                die("<div class='error-box'>
                       <h3>❌ Akses Dilarang!</h3>
                       <p>Mengandung kata terlarang: <code>$bad</code></p>
                     </div>");
            }
        }

        // Masih LFI karena langsung include tanpa realpath()
        $path = "files/" . $file;

        if (file_exists($path)) {
            echo "<div class='file-content'>";
            echo "<h2>Isi file: <code>$file</code></h2>";
            echo "<pre class='file-display'>";
            readfile($path);
            echo "</pre>";
            echo "</div>";
        } else {
            echo "<div class='error-box'>
                    <p>❌ File tidak ditemukan: <code>$file</code></p>
                  </div>";
        }
    }
    ?>
</div>
</body>
</html>