<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pencarian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🔍 Hasil Pencarian</h1>
        
        <?php
        if (!isset($_GET['q']) || trim($_GET['q']) === '') {
            die('<p class="error">Query kosong! <a href="index.php">Kembali</a></p>');
        }

        $q = $_GET['q'];

        echo "<p>Anda mencari: <strong>" . $q . "</strong></p>";
        echo "<p>Maaf, tidak ditemukan hasil untuk " . $q . "</p>";

        // Flag hanya muncul kalau ada cookie khusus (buat admin bot)
        if (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
            echo "<div class='flag'>Flag: UKL2025TKJ{refl3ct3d_1s_e4sy_r1ght?}</div>";
        }
        ?>
        
        <br>
        <a href="index.php">🔙 Kembali ke pencarian</a>
    </div>
</body>
</html>