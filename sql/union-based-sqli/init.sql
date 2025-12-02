CREATE DATABASE IF NOT EXISTS perpus;
USE perpus;

CREATE TABLE buku (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(200),
    penulis VARCHAR(100),
    tahun INT
);

INSERT INTO buku (judul, penulis, tahun) VALUES
('Pemrograman Web untuk Pemula', 'Pak Budi', 2023),
('Jaringan Komputer Dasar', 'Ibu Siti', 2024),
('Basis Data MySQL', 'Pak Ahmad', 2022);

-- Tabel rahasia berisi flag
CREATE TABLE flag (
    id INT,
    secret VARCHAR(100)
);

INSERT INTO flag VALUES (1, 'UKL2025TKJ{un10n_s3l3ct_m4st3r}');