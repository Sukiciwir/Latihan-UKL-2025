<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer - UKL 2025</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #4a5568;
            text-align: center;
        }
        .form-container {
            background: #f7fafc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        input[type="text"] {
            width: 70%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
        }
        button {
            padding: 12px 20px;
            background: #4299e1;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #3182ce;
        }
        .file-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            white-space: pre-wrap;
            font-family: monospace;
            max-height: 400px;
            overflow-y: auto;
        }
        .flag {
            background: #c6f6d5;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #48bb78;
        }
        .note {
            background: #feebc8;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #dd6b21;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📁 File Viewer - UKL 2025</h1>
        <p>Sistem ini memungkinkan Anda untuk melihat file-file dokumentasi.</p>
        
        <div class="form-container">
            <form method="GET">
                <input type="text" name="file" placeholder="contoh: doc1.txt" value="<?= htmlspecialchars($_GET['file'] ?? '') ?>">
                <button type="submit">Lihat File</button>
            </form>
        </div>

        <?php
        // VULNERABILITY: Tidak ada validasi path, memungkinkan directory traversal
        // SECURE PRACTICE: Harus menggunakan whitelist dari file yang diizinkan
        if (isset($_GET['file'])) {
            $file = $_GET['file'];
            $path = "files/" . $file;
            
            if (file_exists($path)) {
                echo "<div class='file-content'>";
                echo htmlspecialchars(file_get_contents($path));
                echo "</div>";
            } else {
                echo "<div class='note'>File tidak ditemukan: " . htmlspecialchars($path) . "</div>";
                
                // Info untuk pembelajaran
                echo "<div class='note'><strong>Info Keamanan:</strong> Sistem ini rawan terhadap Directory Traversal. 
                Coba gunakan teknik seperti <code>../../../etc/passwd</code> untuk mengakses file di luar direktori yang ditentukan.</div>";
            }
        } else {
            echo "<div class='note'>Silakan masukkan nama file untuk dilihat. Contoh: <code>doc1.txt</code></div>";
        }
        ?>
        
        <div class="note">
            <strong>Daftar file yang tersedia:</strong>
            <ul>
                <li>doc1.txt</li>
                <li>doc2.txt</li>
                <li>readme.txt</li>
            </ul>
        </div>
    </div>
    
    <?php
    // Highlight source code untuk pembelajaran
    if (isset($_GET['view-source'])) {
        highlight_file(__FILE__);
    }
    ?>
</body>
</html>