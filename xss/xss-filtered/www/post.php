<?php
require 'filter.php';

if ($_POST['name'] && $_POST['message']) {
    $name = htmlspecialchars($_POST['name']);
    $message = sanitize_xss($_POST['message']);  // ← DI SINI FILTER DITERAPKAN
    
    $entry = "<strong>$name:</strong> $message<hr>";
    
    file_put_contents('posts.txt', $entry . "\n---\n", FILE_APPEND);
}

header('Location: index.php');
exit;
?>