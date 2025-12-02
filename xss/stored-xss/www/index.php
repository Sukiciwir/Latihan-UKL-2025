<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Sekolah - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✍️ Buku Tamu Sekolah</h1>
        <p>Tinggalkan pesan untuk teman-temanmu!</p>

        <form action="post.php" method="POST">
            <input type="text" name="name" placeholder="Nama kamu" required maxlength="50">
            <textarea name="message" placeholder="Pesan kamu..." required maxlength="500"></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>

        <h2>Pesan Terbaru</h2>
        <div class="comments">
            <?php
            $stmt = $db->query("SELECT name, message, created_at FROM comments ORDER BY id DESC LIMIT 50");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // STORED XSS VULN: TIDAK ADA HTML ESCAPING SAMA SEKALI
                echo "<div class='comment'>";
                echo "<strong>" . $row['name'] . "</strong> <small>" . $row['created_at'] . "</small>";
                echo "<p>" . $row['message'] . "</p>";   // ← KERENTANAN DI SINI
                echo "</div>";
            }

            // Flag hanya muncul kalau ada cookie admin (untuk admin bot)
            if (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
                echo "<div class='flag'>Flag: UKL2025TKJ{st0r3d_xss_1s_d4ng3r0us}</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>