<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

function redirectWithError(string $message): void
{
    header('Location: upload.php?error=' . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '') {
    redirectWithError('Judul multimedia wajib diisi.');
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    redirectWithError('Silakan pilih file yang valid terlebih dahulu.');
}

$file = $_FILES['file'];
$originalName = basename($file['name']);
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$fileSize = (int) $file['size'];

$allowedExtensions = [
    'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp',
    'mp4', 'webm',
    'mp3', 'wav', 'ogg',
    'pdf', 'doc', 'docx', 'ppt', 'pptx',
    'zip', 'txt'
];

if (!in_array($extension, $allowedExtensions, true)) {
    redirectWithError('Format file .' . $extension . ' tidak didukung.');
}

if ($fileSize > 20 * 1024 * 1024) {
    redirectWithError('Ukuran file melebihi batas maksimal 20 MB.');
}

if ($fileSize <= 0) {
    redirectWithError('File kosong atau rusak.');
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
$uniqueName = time() . '_' . bin2hex(random_bytes(4)) . '_' . $safeName;
$targetPath = $uploadDir . $uniqueName;
$relativePath = 'uploads/' . $uniqueName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    redirectWithError('Gagal memindahkan file ke folder uploads.');
}

try {
    $sql = "INSERT INTO multimedia (title, description, file_path, file_type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("ssss", $title, $description, $relativePath, $extension);

    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }

    $stmt->close();
    $conn->close();

    header('Location: list.php?status=success');
    exit;
} catch (Throwable $e) {
    if (is_file($targetPath)) {
        unlink($targetPath);
    }
    $conn->close();
    redirectWithError('Gagal menyimpan data ke database: ' . $e->getMessage());
}
