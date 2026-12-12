<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';
$conn->close();

$error = trim($_GET['error'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Berkas — Arsip</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="list.php" class="site-brand">Arsip<em>.</em></a>

        <nav class="site-nav">
            <a href="list.php" class="nav-item">Koleksi</a>
            <a href="upload.php" class="nav-item active">Unggah Berkas</a>
        </nav>
    </div>
</header>

<main class="page-wrap">
    <section class="editorial-hero">
        <div>
            <div class="editorial-kicker">Tambah Koleksi</div>
            <h1>Unggah Berkas Baru</h1>
            <p>Simpan gambar, video, audio, atau dokumen baru agar dapat diakses dan dikelola kapan saja.</p>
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
        <form method="POST" action="upload_process.php" enctype="multipart/form-data">
            <div class="field-group">
                <label class="field-label" for="title">Judul</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="field-input"
                    placeholder="Berikan judul yang jelas..."
                    required
                >
            </div>

            <div class="field-group">
                <label class="field-label" for="description">Deskripsi <span>(opsional)</span></label>
                <textarea
                    id="description"
                    name="description"
                    class="field-textarea"
                    placeholder="Tambahkan keterangan singkat tentang berkas ini..."
                ></textarea>
            </div>

            <div class="field-group">
                <label class="field-label">Berkas Multimedia</label>
                <label class="upload-zone" for="fileInput" id="dropzone">
                    <div class="upload-zone-title">Pilih atau jatuhkan berkas di sini</div>
                    <div class="upload-zone-sub">Ukuran maksimal 20 MB</div>
                    <div class="chosen-file" id="fileLabel">Belum ada berkas dipilih</div>
                    <input
                        type="file"
                        id="fileInput"
                        name="file"
                        required
                        accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.mp4,.webm,.mp3,.wav,.ogg,.pdf,.doc,.docx,.ppt,.pptx,.zip,.txt"
                    >
                </label>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-dark">Simpan ke Koleksi</button>
                <a href="list.php" class="btn btn-outline">Batal</a>
            </div>
        </form>

        <aside class="preview-column">
            <h3>Pratinjau</h3>
            <p class="preview-caption">Tampilan berkas sebelum diunggah.</p>

            <div class="preview-stage" id="livePreview">
                <span style="font-size:13px;color:var(--ink-muted);">Belum ada berkas untuk ditampilkan.</span>
            </div>

            <div class="format-note">
                <strong>Format didukung:</strong><br>
                Gambar (JPG, PNG, WEBP, GIF, BMP), Video (MP4, WEBM), Audio (MP3, WAV, OGG), dan Dokumen (PDF, DOC, DOCX, PPT, PPTX, ZIP, TXT).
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
const dropzone = document.getElementById('dropzone');
const fileLabel = document.getElementById('fileLabel');
const livePreview = document.getElementById('livePreview');
let objectUrl = null;

function renderPreview(file) {
    if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    }

    if (!file) {
        fileLabel.textContent = 'Belum ada berkas dipilih';
        livePreview.innerHTML = '<span style="font-size:13px;color:var(--ink-muted);">Belum ada berkas untuk ditampilkan.</span>';
        return;
    }

    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
    fileLabel.textContent = file.name + ' (' + sizeMb + ' MB)';

    const type = file.type || '';
    livePreview.innerHTML = '';

    if (type.startsWith('image/')) {
        objectUrl = URL.createObjectURL(file);
        const img = document.createElement('img');
        img.src = objectUrl;
        img.alt = 'Pratinjau';
        livePreview.appendChild(img);
    } else if (type.startsWith('video/')) {
        objectUrl = URL.createObjectURL(file);
        const video = document.createElement('video');
        video.src = objectUrl;
        video.controls = true;
        livePreview.appendChild(video);
    } else if (type.startsWith('audio/')) {
        objectUrl = URL.createObjectURL(file);
        const audio = document.createElement('audio');
        audio.src = objectUrl;
        audio.controls = true;
        livePreview.appendChild(audio);
    } else {
        const div = document.createElement('div');
        div.innerHTML = '<div style="font-family:var(--font-serif);font-size:24px;margin-bottom:4px;">Siap diunggah</div>'
            + '<div style="font-size:12px;color:var(--ink-muted);overflow-wrap:anywhere;">'
            + file.name.replace(/</g, '&lt;') + '</div>';
        livePreview.appendChild(div);
    }
}

fileInput.addEventListener('change', () => renderPreview(fileInput.files[0] || null));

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
        renderPreview(e.dataTransfer.files[0]);
    }
});
</script>

</body>
</html>
