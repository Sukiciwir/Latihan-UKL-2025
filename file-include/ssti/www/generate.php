<?php
highlight_file(__FILE__);  // biar siswa bisa lihat source

if (!isset($_POST['name'])) die("Akses langsung dilarang");

$name   = $_POST['name'] ?? 'Nama Siswa';
$school = $_POST['school'] ?? 'SMK Negeri';

// Template yang di-render pakai eval() → SSTI!
$template = <<<EOT
<!DOCTYPE html>
<html>
<head><title>Sertifikat UKL 2025</title></head>
<body style="text-align:center;padding:50px;font-family:Arial">
    <h1>SERTIFIKAT</h1>
    <h2>UKL 2025 Tingkat Kabupaten/Kota</h2>
    <hr>
    <h3>Diberikan kepada:</h3>
    <h1 style="color:#d63384">$name</h1>
    <p>dari <strong>$school</strong></p>
    <p>Telah berhasil menyelesaikan semua challenge keamanan siber.</p>
    <br><br>
    <p>Jakarta, 15 Desember 2025</p>
</body>
</html>
EOT;

// VULN: eval() tanpa sandbox → full RCE
eval("?> $template <?php ");
?>