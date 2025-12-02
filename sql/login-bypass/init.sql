USE ukl2025;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

-- User biasa
INSERT IGNORE INTO users (username, password, role) VALUES 
('rijal', 'rijalganteng', 'user'),
('siti', 'passwordku', 'user');

-- Admin (password: admin2025)
INSERT IGNORE INTO users (username, password, role) VALUES
('admin', '$2y$10$z8Yk9j3k5l6m7n8o9p0q1r2s3t4u5v6w7x8y9z0', 'admin');

-- Flag table for the challenge
CREATE TABLE IF NOT EXISTS flag (
    id INT,
    secret VARCHAR(100)
);

INSERT INTO flag VALUES (1, 'UKL2025TKJ{sql1_inj3cti0n_cl4ss1c}');