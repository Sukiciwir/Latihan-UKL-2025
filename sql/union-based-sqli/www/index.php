<?php require 'config.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Katalog Buku</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <h1>Katalog Buku Perpustakaan</h1>
    <table>
        <tr><th>ID</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Aksi</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM buku ORDER BY id");
        while($row = $res->fetch_assoc()){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['judul']}</td>
                <td>{$row['penulis']}</td>
                <td>{$row['tahun']}</td>
                <td><a href='detail.php?id={$row['id']}'>Detail</a></td>
            </tr>";
        }
        ?>
    </table>
</div>
</body></html>