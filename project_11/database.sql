-- Database untuk MediaVault (Project 11 - Manajemen Multimedia)
-- Import file ini melalui phpMyAdmin di XAMPP, atau jalankan langsung aplikasi
-- karena db.php sudah mendukung pembuatan database & tabel otomatis.

CREATE DATABASE IF NOT EXISTS `multimedia_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `multimedia_db`;

CREATE TABLE IF NOT EXISTS `multimedia` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
