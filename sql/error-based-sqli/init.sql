CREATE DATABASE IF NOT EXISTS ukl2025;
USE ukl2025;

CREATE TABLE siswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nis VARCHAR(20),
    nama VARCHAR(100)
);

INSERT INTO siswa (nis, nama) VALUES
('2024001', 'Budi Santoso'),
('2024002', 'Siti Aminah'),
('2024003', 'Ahmad zaki');

-- Tabel rahasia berisi flag
CREATE TABLE users (
    id INT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

INSERT INTO users VALUES 
(1, 'admin', 'UKL2025TKJ{3rr0r_b4s3d_1nj3cti0n}');