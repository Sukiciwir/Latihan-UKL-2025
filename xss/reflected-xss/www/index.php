<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Search Me - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🔍 Search Me!</h1>
        <p>Cari apa saja di sini...</p>
        
        <form action="search.php" method="GET">
            <input type="text" name="q" placeholder="Ketik kata kunci..." required autofocus>
            <button type="submit">Cari</button>
        </form>

        <div class="result">
            <?php
            if (isset($_GET['q'])) {
                $query = $_GET['q'];
                echo "<h2>Hasil pencarian untuk: <span class='highlight'>" . $query . "</span></h2>";
                echo "<p>Kami tidak menemukan apa pun untuk '<strong>" . $query . "</strong>'. Coba kata lain!</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>