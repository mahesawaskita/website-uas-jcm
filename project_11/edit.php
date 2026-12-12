<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: list.php?status=invalid');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM multimedia WHERE id = ?");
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
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = "Judul multimedia wajib diisi.";
    } else {
        $oldPath = $data['file_path'];
        $newPath = $oldPath;
        $newType = $data['file_type'];
        $uploadedNewFile = false;
        $newAbsolutePath = '';

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['file'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = "Terjadi kesalahan saat mengunggah berkas pengganti.";
            } else {
                $originalName = basename($file['name']);
                $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowedExtensions = [
                    'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp',
                    'mp4', 'webm',
                    'mp3', 'wav', 'ogg',
                    'pdf', 'doc', 'docx', 'ppt', 'pptx',
                    'zip', 'txt'
                ];

                if (!in_array($extension, $allowedExtensions, true)) {
                    $error = "Format berkas tidak didukung.";
                } elseif ($file['size'] > 20 * 1024 * 1024) {
                    $error = "Ukuran berkas maksimal 20 MB.";
                } elseif ($file['size'] <= 0) {
                    $error = "Berkas kosong atau tidak valid.";
                } else {
                    $uploadDir = __DIR__ . '/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
                    $uniqueName = time() . '_' . bin2hex(random_bytes(4)) . '_' . $safeName;
                    $newAbsolutePath = $uploadDir . $uniqueName;
                    $newPath = 'uploads/' . $uniqueName;
                    $newType = $extension;

                    if (move_uploaded_file($file['tmp_name'], $newAbsolutePath)) {
                        $uploadedNewFile = true;
                    } else {
                        $error = "Gagal menyimpan berkas baru.";
                    }
                }
            }
        }

        if ($error === '') {
            $sql = "UPDATE multimedia SET title = ?, description = ?, file_path = ?, file_type = ? WHERE id = ?";
            $update = $conn->prepare($sql);

            if (!$update) {
                $error = "Gagal menyiapkan query: " . $conn->error;
            } else {
                $update->bind_param("ssssi", $title, $description, $newPath, $newType, $id);

                if ($update->execute()) {
                    $update->close();

                    if ($uploadedNewFile) {
                        $oldActual = isValidUploadFile($oldPath, __DIR__);
                        if ($oldActual !== null) {
                            unlink($oldActual);
                        }
                    }

                    $conn->close();
                    header('Location: list.php?status=updated');
                    exit;
                } else {
                    $error = "Gagal memperbarui data: " . $update->error;
                    $update->close();

                    if ($uploadedNewFile && is_file($newAbsolutePath)) {
                        unlink($newAbsolutePath);
                    }
                }
            }
        }
    }
}

$currentPath = str_replace('\\', '/', $data['file_path']);
$currentName = basename($currentPath);
$currentExtension = strtolower(pathinfo($currentName, PATHINFO_EXTENSION));
$currentCategory = getMediaCategory($currentExtension);
$currentUrl = fileUrl($currentPath);
$actualFile = isValidUploadFile($currentPath, __DIR__);
$fileExists = $actualFile !== null;
$fileSizeFormatted = $fileExists ? formatSize((int) filesize($actualFile)) : '-';

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Berkas — Arsip</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="list.php" class="site-brand">Arsip<em>.</em></a>

        <nav class="site-nav">
            <a href="list.php" class="nav-item active">Koleksi</a>
            <a href="upload.php" class="btn btn-dark btn-sm">Unggah Berkas</a>
        </nav>
    </div>
</header>

<main class="page-wrap">
    <section class="editorial-hero">
        <div>
            <div class="editorial-kicker">Sunting Data</div>
            <h1>Ubah Informasi Berkas</h1>
            <p>Perbarui judul, deskripsi, atau unggah berkas baru untuk menggantikan berkas yang tersimpan saat ini.</p>
        </div>
        <div>
            <a href="list.php" class="btn btn-outline btn-sm">&larr; Kembali ke Koleksi</a>
        </div>
    </section>

    <?php if ($error !== ''): ?>
        <div class="notice notice-error">
            <span><?= e($error) ?></span>
            <button type="button" class="notice-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>

    <div class="form-sheet">
        <form action="edit.php?id=<?= (int) $id ?>" method="POST" enctype="multipart/form-data">
            <div class="field-group">
                <label class="field-label" for="title">Judul</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="field-input"
                    value="<?= e($_POST['title'] ?? $data['title']) ?>"
                    required
                >
            </div>

            <div class="field-group">
                <label class="field-label" for="description">Deskripsi <span>(opsional)</span></label>
                <textarea
                    id="description"
                    name="description"
                    class="field-textarea"
                ><?= e($_POST['description'] ?? ($data['description'] ?? '')) ?></textarea>
            </div>

            <div class="field-group">
                <label class="field-label">Ganti Berkas <span>(kosongkan jika tetap)</span></label>
                <label class="upload-zone" for="fileInput" id="dropzone">
                    <div class="upload-zone-title">Pilih berkas pengganti</div>
                    <div class="upload-zone-sub">Berkas lama otomatis terhapus jika diganti</div>
                    <div class="chosen-file" id="fileLabel">Tetap gunakan berkas saat ini</div>
                    <input
                        type="file"
                        id="fileInput"
                        name="file"
                        accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.mp4,.webm,.mp3,.wav,.ogg,.pdf,.doc,.docx,.ppt,.pptx,.zip,.txt"
                    >
                </label>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                <a href="list.php" class="btn btn-outline">Batal</a>
            </div>
        </form>

        <aside class="preview-column">
            <h3>Berkas Saat Ini</h3>
            <p class="preview-caption"><?= e($currentName) ?></p>

            <div class="preview-stage">
                <?php if (!$fileExists): ?>
                    <span style="font-size:13px;color:var(--danger);">Berkas fisik tidak ditemukan.</span>
                <?php elseif ($currentCategory === 'image'): ?>
                    <img src="<?= e($currentUrl) ?>" alt="<?= e($data['title']) ?>">
                <?php elseif ($currentCategory === 'video'): ?>
                    <video controls preload="metadata" playsinline>
                        <source src="<?= e($currentUrl) ?>" type="video/<?= e($currentExtension) ?>">
                    </video>
                <?php elseif ($currentCategory === 'audio'): ?>
                    <audio controls>
                        <source src="<?= e($currentUrl) ?>" type="audio/<?= e($currentExtension) ?>">
                    </audio>
                <?php else: ?>
                    <a href="<?= e($currentUrl) ?>" target="_blank" class="btn btn-outline btn-sm">
                        Buka Dokumen (<?= e(strtoupper($currentExtension)) ?>)
                    </a>
                <?php endif; ?>
            </div>

            <div class="format-note" style="display:flex;justify-content:space-between;">
                <span>Format: <strong><?= e(strtoupper($currentExtension)) ?></strong></span>
                <span>Ukuran: <strong><?= e($fileSizeFormatted) ?></strong></span>
            </div>
        </aside>
    </div>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <span>Arsip Multimedia</span>
        <span>&copy; <?= date('Y') ?></span>
    </div>
</footer>

<script>
const fileInput = document.getElementById('fileInput');
const fileLabel = document.getElementById('fileLabel');
const dropzone = document.getElementById('dropzone');

fileInput.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
        const f = fileInput.files[0];
        fileLabel.textContent = 'Berkas baru: ' + f.name + ' (' + (f.size / (1024 * 1024)).toFixed(2) + ' MB)';
    } else {
        fileLabel.textContent = 'Tetap gunakan berkas saat ini';
    }
});

['dragenter', 'dragover'].forEach((evt) => {
    dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });
});
['dragleave', 'drop'].forEach((evt) => {
    dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
    });
});
dropzone.addEventListener('drop', (e) => {
    if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        fileInput.files = e.dataTransfer.files;
        fileInput.dispatchEvent(new Event('change'));
    }
});
</script>

</body>
</html>
