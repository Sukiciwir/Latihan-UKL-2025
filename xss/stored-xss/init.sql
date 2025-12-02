CREATE TABLE IF NOT EXISTS comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Seed komentar biasa
INSERT INTO comments (name, message) VALUES 
('Admin', 'Selamat datang di buku tamu sekolah!'),
('Rijal', 'Halo semua, semangat belajar ya!'),
('Sugeng', 'Webnya bagus banget nih :)');