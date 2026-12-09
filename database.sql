CREATE DATABASE IF NOT EXISTS yatarafa_kos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE yatarafa_kos;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rooms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    location VARCHAR(160) NOT NULL,
    price_per_month INT UNSIGNED NOT NULL,
    facilities VARCHAR(255) NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO rooms (name, location, price_per_month, facilities)
SELECT 'Kamar Nyaman', 'Yogyakarta', 1250000, 'Wi-Fi, kamar mandi dalam, dan tempat tidur'
WHERE NOT EXISTS (SELECT 1 FROM rooms WHERE name = 'Kamar Nyaman');

INSERT INTO rooms (name, location, price_per_month, facilities)
SELECT 'Kamar Tenang', 'Bandung', 1500000, 'Wi-Fi, meja belajar, dan lemari'
WHERE NOT EXISTS (SELECT 1 FROM rooms WHERE name = 'Kamar Tenang');

INSERT INTO rooms (name, location, price_per_month, facilities)
SELECT 'Kamar Rindang', 'Malang', 1000000, 'Wi-Fi, area parkir, dan dapur bersama'
WHERE NOT EXISTS (SELECT 1 FROM rooms WHERE name = 'Kamar Rindang');
