<?php
require 'config.php';
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <h1>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
        <p>Anda berhasil login sebagai <strong><?= $_SESSION['role'] ?></strong></p>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="flag">
                Flag: UKL2025TKJ{sql1_inj3cti0n_cl4ss1c}
            </div>
        <?php else: ?>
            <p>Kamu bukan admin. Flag hanya untuk admin!</p>
        <?php endif; ?>

        <br>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>