<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pencarian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>🔍 Hasil Pencarian</h1>
        </header>

        <?php
        if (!isset($_GET['q']) || trim($_GET['q']) === '') {
            die('<p class="error">Query kosong! <a href="index.php">Kembali</a></p>');
        }

        $q = $_GET['q'];

        // VULNERABILITY: Direct output of user input without sanitization
        // SECURE PRACTICE: Use htmlspecialchars() to prevent XSS
        echo "<p>Anda mencari: <strong>" . htmlspecialchars($q) . "</strong></p>";
        echo "<p>Maaf, tidak ditemukan hasil untuk " . htmlspecialchars($q) . "</p>";

        // Flag hanya muncul kalau ada cookie khusus (buat admin bot)
        if (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
            echo "<div class='flag'>Flag: UKL2025TKJ{refl3ct3d_1s_e4sy_r1ght?}</div>";
        }
        ?>

        <br>
        <a href="index.php">🔙 Kembali ke pencarian</a>

        <div class="security-note">
            <h3>🔒 Catatan Keamanan:</h3>
            <p>Challenge ini memiliki kerentanan XSS Reflected karena input pengguna langsung dioutput ke halaman tanpa sanitasi.</p>
            <p><strong>Solusi:</strong> Gunakan <code>htmlspecialchars()</code> saat menampilkan input pengguna.</p>
        </div>
    </div>
</body>
</html>