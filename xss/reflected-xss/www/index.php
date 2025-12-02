<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Me - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🔍 Search Me!</h1>
        <p>Cari apa saja di sini... (termasuk XSS!)</p>

        <form action="search.php" method="GET" class="search-form">
            <input type="text" name="q" placeholder="Ketik kata kunci..." required autofocus>
            <button type="submit">Cari</button>
        </form>

        <div class="result">
            <?php
            if (isset($_GET['q'])) {
                $query = htmlspecialchars($_GET['q']); // Added basic protection for display
                echo "<h2>Hasil pencarian untuk: <span class='highlight'>" . $query . "</span></h2>";
                echo "<p>Kami tidak menemukan apa pun untuk '<strong>" . $query . "</strong>'. Coba kata lain!</p>";
            }
            ?>
        </div>

        <div class="info-box">
            <h3>Info Penting:</h3>
            <p>Challenge ini memiliki kerentanan XSS Reflected. Coba masukkan input seperti <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
        </div>
    </div>
</body>
</html>