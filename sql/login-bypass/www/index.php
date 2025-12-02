<?php require 'config.php';
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Sekolah - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <div class="header">
            <h1>🔐 Login Admin</h1>
            <p>Silakan masuk ke panel admin</p>
        </div>

        <form method="POST" class="login-form">
            <input type="text" name="username" placeholder="Username" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <?php
        if ($_POST) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // VULN SQL INJECTION CLASSIC – RAW QUERY!
            // SECURE PRACTICE: Gunakan prepared statements
            $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
            $result = $mysqli->query($query);

            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('Location: dashboard.php');
                exit;
            } else {
                echo '<p class="error">Username atau password salah!</p>';
            }
        }
        ?>
        <div class="hint-box">
            <h3>💡 Info Challenge:</h3>
            <p>Challenge ini memiliki kerentanan SQL Injection tipe Login Bypass. Coba gunakan payload seperti: <code>admin'--</code></p>
        </div>

        <div class="security-note">
            <h3>🔒 Catatan Keamanan:</h3>
            <p>Challenge ini memiliki kerentanan SQL Injection karena query SQL dibangun langsung dari input pengguna tanpa sanitasi.</p>
            <p><strong>Solusi:</strong> Gunakan prepared statements untuk memisahkan query dari data.</p>
        </div>
    </div>
</body>
</html>