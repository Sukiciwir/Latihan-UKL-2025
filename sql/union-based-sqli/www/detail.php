<?php require 'config.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Detail Buku</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <h1>Detail Buku</h1>
    <?php
    if(!isset($_GET['id'])){
        die("<p>ID tidak ada!</p>");
    }
    $id = $_GET['id'];

    // VULN: Raw query → UNION SELECT langsung muncul di halaman!
    $query = "SELECT judul, penulis, tahun FROM buku WHERE id = $id";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<div class='book'>
                    <h2>{$row['judul']}</h2>
                    <p>Penulis: {$row['penulis']}</p>
                    <p>Tahun : {$row['tahun']}</p>
                  </div>";
        }
    } else {
        echo "<p class='error'>Buku tidak ditemukan.</p>";
    }
    ?>
    <br><a href="index.php">Kembali ke katalog</a>
</div>
</body></html>