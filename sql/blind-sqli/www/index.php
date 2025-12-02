<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Profil Siswa - Blind SQLi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cek Profil Siswa</h1>
    <form method="GET">
        <input type="text" name="id" placeholder="Masukkan ID siswa (1-3)" required autofocus>
        <button type="submit">Cek Profil</button>
    </form>

    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // VULN: Raw query, tapi tidak tampilkan apapun kecuali benar
        $query = "SELECT nama, kelas FROM siswa WHERE id = $id";
        $result = $conn->query($query);

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            echo "<div class='success'>
                    <h3>Profil Ditemukan!</h3>
                    <p>Nama : {$row['nama']}</p>
                    <p>Kelas: {$row['kelas']}</p>
                  </div>";
        } else {
            // TIDAK ADA OUTPUT SAMA SEKALI → Blind!
            // Tapi kita tetap jalankan query rahasia di sini
            $conn->query("SELECT * FROM secret_flag WHERE id=1 AND $id=1"); // biar sqlmap bisa detect
        }
    }
    ?>
</div>
</body>
</html>