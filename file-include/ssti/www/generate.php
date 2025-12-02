<?php
highlight_file(__FILE__);  // biar siswa bisa lihat source

if (!isset($_POST['name'])) die("Akses langsung dilarang");

$name   = $_POST['name'] ?? 'Nama Siswa';
$school = $_POST['school'] ?? 'SMK Negeri';

// Raw template dari user input
$template = <<<EOT
<!DOCTYPE html>
<html>
<head><title>Sertifikat UKL 2025</title></head>
<body style="text-align:center;padding:50px;font-family:Arial">
    <h1>SERTIFIKAT</h1>
    <h2>UKL 2025 Tingkat Kabupaten/Kota</h2>
    <hr>
    <h3>Diberikan kepada:</h3>
    <h1 style="color:#d63384">{{name}}</h1>
    <p>dari <strong>{{school}}</strong></p>
    <p>Telah berhasil menyelesaikan semua challenge keamanan siber.</p>
    <br><br>
    <p>Jakarta, 15 Desember 2025</p>
</body>
</html>
EOT;

// Fungsi template engine sederhana dengan ekspresi
function process_template($template, $data) {
    // Proses ekspresi dalam kurung kurawal ganda: ${...}
    // Misalnya: ${7*7} -> eval hasilnya
    // VULN: Ini memungkinkan eksekusi kode arbitrer
    $template = preg_replace_callback('/\$\{([^}]+)\}/', function($matches) {
        // VULN: Eksekusi ekspresi apa pun
        // Inilah yang membuat SSTI berbahaya
        $expr = $matches[1];
        // Evaluasi ekspresi - INI KERENTANANNYA
        // Seharusnya ekspresi seperti ini tidak boleh dieksekusi
        $result = eval("return $expr;");
        return $result;
    }, $template);

    // Ganti placeholder dengan data
    foreach ($data as $key => $value) {
        $template = str_replace("{{$key}}", $value, $template);
    }

    return $template;
}

// Data untuk template
$data = [
    'name' => $name,
    'school' => $school
];

// Proses template dan tampilkan
echo process_template($template, $data);
?>