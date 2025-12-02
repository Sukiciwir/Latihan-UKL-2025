<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Siswa - Error-Based SQLi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header class="page-header">
        <h1>🔍 Cari Data Siswa</h1>
        <p>Masukkan ID siswa untuk mencari informasi</p>
    </header>

    <form method="GET" class="search-form">
        <input type="text" name="id" placeholder="Masukkan ID siswa (contoh: 1)" required autofocus>
        <button type="submit">Cari</button>
    </form>

    <div class="info-box">
        <h3>💡 Info Challenge:</h3>
        <p>Challenge ini memiliki kerentanan Error-Based SQL Injection. Error database akan ditampilkan langsung. Coba input seperti <code>1 OR 1=1</code> atau <code>1 AND (SELECT * FROM (SELECT(SLEEP(5)))a)</code></p>
    </div>

    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // VULN: RAW QUERY + ERROR DITAMPILKAN LANGSUNG
        $query = "SELECT nis, nama FROM siswa WHERE id = $id";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<div class='result success'>
                    <h3>✅ Hasil Pencarian</h3>
                    <div class='student-info'>
                        <p><strong>NIS:</strong> {$row['nis']}</p>
                        <p><strong>Nama:</strong> {$row['nama']}</p>
                    </div>
                  </div>";
        } else {
            // Error ditampilkan mentah-mentah → kunci exploit
            echo "<div class='result error'>";
            echo "<h3>❌ Tidak ditemukan siswa dengan ID tersebut.</h3>";
            echo "<div class='error-details'>";
            echo "<p>Detail error:</p>";
            echo "<pre>" . $conn->error . "</pre>";   // ← INI YANG MEMBUKA SEMUA INFORMASI!
            echo "</div>";
            echo "</div>";
        }
    }
    ?>
</div>
</body>
</html>