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
    <title>Login Admin Sekolah - UKL 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h1>Login Admin</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <?php
        if ($_POST) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // VULN SQL INJECTION CLASSIC – RAW QUERY!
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
        <p class="hint">Hint: Coba username: admin'--</p>
    </div>
</body>
</html>