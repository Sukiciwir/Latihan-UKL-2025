<?php require 'filter.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Wall of Fame - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Wall of Fame</h1>
        <p>Tulis pesan motivasi untuk teman-temanmu!</p>

        <form action="post.php" method="POST">
            <input type="text" name="name" placeholder="Nama" required maxlength="30">
            <textarea name="message" placeholder="Pesan motivasi (HTML boleh dikit)... " required></textarea>
            <button type="submit">Kirim ke Wall of Fame</button>
        </form>

        <h2>Pesan dari Teman-Teman</h2>
        <div class="wall">
            <?php
            $posts = @file_get_contents('posts.txt');
            if ($posts) {
                $lines = explode("\n---\n", trim($posts));
                foreach ($lines as $line) {
                    if (trim($line)) echo "<div class='post'>$line</div>";
                }
            }

            // Admin bot akan buka halaman ini → flag muncul kalau cookie admin ada
            if (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
                echo '<div class="flag">Flag: UKL2025TKJ{byp4ss_bl4ckl1st_1s_fun}</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>