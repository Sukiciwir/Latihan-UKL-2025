<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);

    if ($name && $message) {
        // TIDAK ADA ESCAPING / FILTERING SAMA SEKALI → STORED XSS
        $stmt = $db->prepare("INSERT INTO comments (name, message) VALUES (?, ?)");
        $stmt->execute([$name, $message]);
    }
}

header('Location: index.php');
exit;
?>