<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Siswa - Error-Based SQLi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cari Data Siswa</h1>
    <form method="GET">
        <input type="text" name="id" placeholder="Masukkan ID siswa (contoh: 1)" required autofocus>
        <button type="submit">Cari</button>
    </form>

    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // VULN: RAW QUERY + ERROR DITAMPILKAN LANGSUNG
        $query = "SELECT nis, nama FROM siswa WHERE id = $id";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<div class='result'>
                    <h3>Hasil Pencarian</h3>
                    <p>NIS : {$row['nis']}</p>
                    <p>Nama: {$row['nama']}</p>
                  </div>";
        } else {
            // Error ditampilkan mentah-mentah → kunci exploit
            echo "<div class='error'>Tidak ditemukan siswa dengan ID tersebut.</div>";
            echo "<pre style='background:#fff; padding:15px; border:1px solid #fcc;'>";
            echo $conn->error;   // ← INI YANG MEMBUKA SEMUA INFORMASI!
            echo "</pre>";
        }
    }
    ?>
</div>
</body>
</html>