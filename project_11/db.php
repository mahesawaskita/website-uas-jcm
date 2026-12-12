<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "multimedia_db";

// Koneksi awal ke server MySQL (XAMPP)
$conn = @new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die(
        "<div style='font-family:sans-serif;max-width:520px;margin:60px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;border-radius:12px;'>"
        . "<h3 style='margin:0 0 8px;'>Koneksi Database Gagal</h3>"
        . "<p style='margin:0;font-size:14px;line-height:1.6;'>Pastikan service <strong>MySQL</strong> di XAMPP Control Panel sudah dijalankan.<br>Detail: "
        . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8')
        . "</p></div>"
    );
}

$conn->set_charset("utf8mb4");

// Buat database otomatis jika belum ada
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die("Gagal membuat database: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

if (!$conn->select_db($database)) {
    die("Gagal memilih database: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

// Buat tabel multimedia otomatis jika belum ada
$createTableSql = "CREATE TABLE IF NOT EXISTS `multimedia` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($createTableSql)) {
    die("Gagal menyiapkan tabel multimedia: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

// Helper global
if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('fileUrl')) {
    function fileUrl(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}

if (!function_exists('formatSize')) {
    function formatSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}

if (!function_exists('getMediaCategory')) {
    function getMediaCategory(string $ext): string
    {
        $ext = strtolower($ext);
        $images = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $videos = ['mp4', 'webm'];
        $audios = ['mp3', 'wav', 'ogg'];

        if (in_array($ext, $images, true)) {
            return 'image';
        }
        if (in_array($ext, $videos, true)) {
            return 'video';
        }
        if (in_array($ext, $audios, true)) {
            return 'audio';
        }
        return 'document';
    }
}

if (!function_exists('isValidUploadFile')) {
    function isValidUploadFile(string $relativePath, string $baseDir): ?string
    {
        $uploadsDir = realpath($baseDir . DIRECTORY_SEPARATOR . 'uploads');
        $actualFile = realpath($baseDir . DIRECTORY_SEPARATOR . $relativePath);

        if (
            $uploadsDir !== false &&
            $actualFile !== false &&
            strpos($actualFile, $uploadsDir . DIRECTORY_SEPARATOR) === 0 &&
            is_file($actualFile)
        ) {
            return $actualFile;
        }
        return null;
    }
}
