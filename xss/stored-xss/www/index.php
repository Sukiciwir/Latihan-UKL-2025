<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Sekolah - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✍️ Buku Tamu Sekolah</h1>
            <p>Tinggalkan pesan untuk teman-temanmu!</p>
        </header>

        <div class="form-container">
            <form action="post.php" method="POST">
                <input type="text" name="name" placeholder="Nama kamu" required maxlength="50">
                <textarea name="message" placeholder="Pesan kamu..." required maxlength="500"></textarea>
                <button type="submit">Kirim Pesan</button>
            </form>
        </div>

        <div class="info-box">
            <h3>Info Penting:</h3>
            <p>Challenge ini memiliki kerentanan XSS Stored. Pesan yang dikirim akan disimpan dan ditampilkan kembali ke pengguna lain. Coba masukkan input seperti <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
        </div>

        <h2>Pesan Terbaru</h2>
        <div class="comments">
            <?php
            $stmt = $db->query("SELECT name, message, created_at FROM comments ORDER BY id DESC LIMIT 50");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // STORED XSS VULN: TIDAK ADA HTML ESCAPING SAMA SEKALI
                echo "<div class='comment'>";
                echo "<strong>" . htmlspecialchars($row['name']) . "</strong> <small>" . htmlspecialchars($row['created_at']) . "</small>";
                echo "<p>" . $row['message'] . "</p>";   // ← KERENTANAN DI SINI (intentional for challenge)
                echo "</div>";
            }

            ?>
        </div>

        <!-- Hidden flag that can be accessed by admin bot scripts -->
        <div id="admin-flag" style="display:none;">UKL2025TKJ{st0r3d_xss_1s_d4ng3r0us}</div>
    </div>
</body>
</html>