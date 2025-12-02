<?php
session_start();
if ($_POST['pass'] ?? '' === 'admin123') {
    $_SESSION['admin'] = true;
}
if (!($_SESSION['admin'] ?? false)) {
    die('<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container" style="max-width: 400px;">
    <h1>Admin Login</h1>
    <form method="POST">
        <input type="password" name="pass" placeholder="Password admin" required autofocus>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>');
}
header('Location: logviewer.php');