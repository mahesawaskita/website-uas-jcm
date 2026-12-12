<?php
session_start();

require_once __DIR__ . '/db.php';

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header('Location: list.php');
    exit;
}

$rawId = $_POST['id'] ?? $_GET['id'];
if (!ctype_digit((string) $rawId) || (int) $rawId <= 0) {
    $conn->close();
    header('Location: list.php?status=invalid');
    exit;
}

$id = (int) $rawId;

if (empty($_SESSION['delete_token'])) {
    $_SESSION['delete_token'] = bin2hex(random_bytes(32));
}

$stmt = $conn->prepare("SELECT id, title, file_path, file_type FROM multimedia WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    $conn->close();
    header('Location: list.php?status=notfound');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !isset($_POST['delete_token']) ||
        !hash_equals($_SESSION['delete_token'], $_POST['delete_token'])
    ) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $delete = $conn->prepare("DELETE FROM multimedia WHERE id = ?");
        $delete->bind_param("i", $id);

        if ($delete->execute()) {
            $actualFile = isValidUploadFile($data['file_path'], __DIR__);
            if ($actualFile !== null) {
                unlink($actualFile);
            }

            $delete->close();
            unset($_SESSION['delete_token']);
            $conn->close();

            header('Location: list.php?status=deleted');
            exit;
        } else {
            $error = 'Gagal menghapus berkas. Silakan coba kembali.';
            $delete->close();
        }
    }
}

$relativePath = str_replace('\\', '/', $data['file_path']);
$fileName = basename($relativePath);
$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$category = getMediaCategory($extension);
$fileUrl = fileUrl($relativePath);
$exists = isValidUploadFile($relativePath, __DIR__) !== null;

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Berkas — Arsip</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="list.php" class="site-brand">Arsip<em>.</em></a>

        <nav class="site-nav">
            <a href="list.php" class="nav-item">Koleksi</a>
            <a href="upload.php" class="nav-item">Unggah Berkas</a>
        </nav>
    </div>
</header>

<main class="confirm-wrap">
    <div class="confirm-sheet">
        <h1>Hapus berkas ini?</h1>
        <p class="lead">
            Berkas akan dihapus permanen dari database dan penyimpanan, serta tidak dapat dikembalikan.
        </p>

        <div class="confirm-item">
            <?php if ($exists && $category === 'image'): ?>
                <img src="<?= e($fileUrl) ?>" alt="<?= e($data['title']) ?>" class="confirm-item-thumb">
            <?php else: ?>
                <div class="confirm-item-thumb"><?= e($extension) ?></div>
            <?php endif; ?>

            <div>
                <strong><?= e($data['title']) ?></strong>
                <span><?= e($fileName) ?></span>
            </div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="notice notice-error" style="text-align:left;">
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="delete_token" value="<?= e($_SESSION['delete_token']) ?>">

            <div class="confirm-actions">
                <a href="list.php" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-danger">Hapus Permanen</button>
            </div>
        </form>
    </div>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <span>Arsip Multimedia</span>
        <span>&copy; <?= date('Y') ?></span>
    </div>
</footer>

</body>
</html>
