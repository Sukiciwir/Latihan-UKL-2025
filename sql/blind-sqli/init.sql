CREATE DATABASE IF NOT EXISTS ukl2025;
USE ukl2025;

CREATE TABLE siswa (
    id INT PRIMARY KEY,
    nama VARCHAR(100),
    kelas VARCHAR(10)
);

INSERT INTO siswa VALUES
(1, 'Budi Santoso', 'XI-TKJ1'),
(2, 'Siti Aisyah', 'XI-TKJ2'),
(3, 'Ahmad zaki', 'XI-TKJ3');

-- Tabel rahasia
CREATE TABLE secret_flag (
    id INT PRIMARY KEY,
    info VARCHAR(100)
);

INSERT INTO secret_flag VALUES (1, 'UKL2025TKJ{bl1nd_1nj3cti0n_m4st3r}');