<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

$sql = "SELECT * FROM multimedia ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error database: " . e($conn->error));
}

$items = [];
$counts = [
    'total' => 0,
    'image' => 0,
    'video' => 0,
    'audio' => 0,
    'document' => 0,
];

while ($row = $result->fetch_assoc()) {
    $relativePath = str_replace('\\', '/', $row['file_path']);
    $fileName = basename($relativePath);
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $category = getMediaCategory($extension);
    $actualFile = isValidUploadFile($relativePath, __DIR__);
    $exists = $actualFile !== null;
    $sizeBytes = $exists ? (int) filesize($actualFile) : 0;

    $counts['total']++;
    $counts[$category]++;

    $items[] = [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'description' => $row['description'] ?? '',
        'file_name' => $fileName,
        'file_url' => fileUrl($relativePath),
        'extension' => $extension,
        'category' => $category,
        'exists' => $exists,
        'size_formatted' => $exists ? formatSize($sizeBytes) : '-',
    ];
}

$result->free();
$conn->close();

$statusMap = [
    'success' => ['type' => 'success', 'text' => 'Karya baru berhasil diunggah ke koleksi.'],
    'updated' => ['type' => 'success', 'text' => 'Perubahan berhasil disimpan.'],
    'deleted' => ['type' => 'info', 'text' => 'Berkas telah dihapus dari koleksi.'],
    'invalid' => ['type' => 'error', 'text' => 'ID berkas tidak valid.'],
    'notfound' => ['type' => 'error', 'text' => 'Data yang dicari tidak ditemukan.'],
];

$statusKey = $_GET['status'] ?? '';
$notice = $statusMap[$statusKey] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip — Koleksi Multimedia</title>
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
    <?php if ($notice): ?>
        <div class="notice notice-<?= e($notice['type']) ?>">
            <span><?= e($notice['text']) ?></span>
            <button type="button" class="notice-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>

    <section class="editorial-hero">
        <div>
            <div class="editorial-kicker">Kurasi Multimedia</div>
            <h1>Koleksi Visual &amp; Berkas</h1>
            <p>Ruang penyimpanan terkurasi untuk gambar, rekaman video, audio, dan dokumen penting dalam satu tempat yang rapi.</p>
        </div>
        <div class="editorial-meta">
            <strong><?= $counts['total'] ?></strong>
            <span>berkas tersimpan</span>
        </div>
    </section>

    <section class="controls-bar">
        <div class="tab-filters">
            <button type="button" class="tab-btn active" data-filter="all">Semua <span><?= $counts['total'] ?></span></button>
            <button type="button" class="tab-btn" data-filter="image">Foto <span><?= $counts['image'] ?></span></button>
            <button type="button" class="tab-btn" data-filter="video">Video <span><?= $counts['video'] ?></span></button>
            <button type="button" class="tab-btn" data-filter="audio">Audio <span><?= $counts['audio'] ?></span></button>
            <button type="button" class="tab-btn" data-filter="document">Dokumen <span><?= $counts['document'] ?></span></button>
        </div>

        <div class="controls-right">
            <div class="search-field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="searchInput" placeholder="Cari judul atau berkas...">
            </div>

            <div class="view-toggle">
                <button type="button" id="btnGallery" class="active">Galeri</button>
                <span>/</span>
                <button type="button" id="btnList">Daftar</button>
            </div>
        </div>
    </section>

    <?php if ($counts['total'] === 0): ?>
        <section class="empty-gallery">
            <h2>Koleksi masih kosong</h2>
            <p>Unggah foto, video, audio, atau dokumen pertamamu untuk mulai membangun arsip.</p>
            <a href="upload.php" class="btn btn-dark">Unggah Berkas Pertama</a>
        </section>
    <?php else: ?>
        <!-- EDITORIAL GALLERY VIEW -->
        <section class="gallery-grid" id="galleryGrid">
            <?php foreach ($items as $item): ?>
                <article
                    class="gallery-item filterable"
                    data-category="<?= e($item['category']) ?>"
                    data-search="<?= e(strtolower($item['title'] . ' ' . $item['file_name'] . ' ' . $item['extension'])) ?>"
                >
                    <div class="media-frame <?= $item['category'] === 'video' ? 'is-video' : '' ?>">
                        <?php if (!$item['exists']): ?>
                            <span style="font-size:12.5px;color:var(--danger);">Berkas tidak ditemukan</span>
                        <?php elseif ($item['category'] === 'image'): ?>
                            <img
                                src="<?= e($item['file_url']) ?>"
                                alt="<?= e($item['title']) ?>"
                                loading="lazy"
                                onclick="openLightbox('image', '<?= e($item['file_url']) ?>', '<?= e($item['title']) ?>', '<?= e($item['file_name']) ?>')"
                            >
                            <button
                                type="button"
                                class="zoom-trigger"
                                onclick="openLightbox('image', '<?= e($item['file_url']) ?>', '<?= e($item['title']) ?>', '<?= e($item['file_name']) ?>')"
                            >Perbesar</button>
                        <?php elseif ($item['category'] === 'video'): ?>
                            <video controls preload="metadata" playsinline>
                                <source src="<?= e($item['file_url']) ?>" type="video/<?= e($item['extension']) ?>">
                            </video>
                            <button
                                type="button"
                                class="zoom-trigger"
                                onclick="openLightbox('video', '<?= e($item['file_url']) ?>', '<?= e($item['title']) ?>', '<?= e($item['file_name']) ?>', '<?= e($item['extension']) ?>')"
                            >Layar Penuh</button>
                        <?php elseif ($item['category'] === 'audio'): ?>
                            <div class="audio-card-inner">
                                <span class="audio-label">Rekaman Audio</span>
                                <audio controls preload="metadata">
                                    <source src="<?= e($item['file_url']) ?>" type="audio/<?= e($item['extension']) ?>">
                                </audio>
                            </div>
                        <?php else: ?>
                            <a href="<?= e($item['file_url']) ?>" target="_blank" class="doc-card-inner">
                                <span class="doc-ext"><?= e(strtoupper($item['extension'])) ?></span>
                                <span class="doc-link-text">Buka Dokumen</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="item-meta-top">
                        <h2 class="item-title"><?= e($item['title']) ?></h2>
                        <span class="item-ext"><?= e($item['extension']) ?></span>
                    </div>

                    <?php if ($item['description'] !== ''): ?>
                        <p class="item-desc"><?= e($item['description']) ?></p>
                    <?php endif; ?>

                    <div class="item-footer">
                        <span><?= e($item['size_formatted']) ?></span>
                        <div class="item-actions">
                            <a href="edit.php?id=<?= $item['id'] ?>" class="text-link">Ubah</a>
                            <span>&middot;</span>
                            <a href="delete.php?id=<?= $item['id'] ?>" class="text-link danger">Hapus</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- EDITORIAL INDEX / LIST VIEW -->
        <section class="index-list" id="indexList">
            <?php foreach ($items as $item): ?>
                <div
                    class="index-row filterable"
                    data-category="<?= e($item['category']) ?>"
                    data-search="<?= e(strtolower($item['title'] . ' ' . $item['file_name'] . ' ' . $item['extension'])) ?>"
                >
                    <div class="index-thumb">
                        <?php if ($item['exists'] && $item['category'] === 'image'): ?>
                            <img
                                src="<?= e($item['file_url']) ?>"
                                alt="<?= e($item['title']) ?>"
                                onclick="openLightbox('image', '<?= e($item['file_url']) ?>', '<?= e($item['title']) ?>', '<?= e($item['file_name']) ?>')"
                            >
                        <?php else: ?>
                            <span><?= e($item['extension']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="index-title"><?= e($item['title']) ?></span>
                        <?php if ($item['description'] !== ''): ?>
                            <div class="index-sub"><?= e(mb_strimwidth($item['description'], 0, 80, '...')) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="index-filename">
                        <a href="<?= e($item['file_url']) ?>" target="_blank" class="text-link"><?= e($item['file_name']) ?></a>
                    </div>

                    <div class="index-size"><?= e($item['size_formatted']) ?></div>

                    <div class="item-actions" style="justify-content:flex-end;">
                        <a href="edit.php?id=<?= $item['id'] ?>" class="text-link">Ubah</a>
                        <span>&middot;</span>
                        <a href="delete.php?id=<?= $item['id'] ?>" class="text-link danger">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="empty-gallery" id="noMatch" style="display:none;">
            <h2>Tidak ditemukan</h2>
            <p>Tidak ada berkas yang sesuai dengan kata kunci atau kategori yang dipilih.</p>
        </section>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <span>Arsip Multimedia</span>
        <span>&copy; <?= date('Y') ?></span>
    </div>
</footer>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="if(event.target === this) closeLightbox()">
    <div class="lightbox-inner">
        <div class="lightbox-top">
            <h3 id="lbTitle"></h3>
            <button type="button" class="lightbox-close" onclick="closeLightbox()">Tutup</button>
        </div>
        <div class="lightbox-media" id="lbMedia"></div>
        <div class="lightbox-bottom">
            <span id="lbFilename"></span>
            <a id="lbLink" href="#" target="_blank">Buka berkas asli &rarr;</a>
        </div>
    </div>
</div>

<script>
const galleryGrid = document.getElementById('galleryGrid');
const indexList = document.getElementById('indexList');
const btnGallery = document.getElementById('btnGallery');
const btnList = document.getElementById('btnList');

function setView(mode) {
    if (!galleryGrid || !indexList) return;
    if (mode === 'list') {
        galleryGrid.classList.add('hidden');
        indexList.classList.add('active');
        btnList.classList.add('active');
        btnGallery.classList.remove('active');
    } else {
        galleryGrid.classList.remove('hidden');
        indexList.classList.remove('active');
        btnGallery.classList.add('active');
        btnList.classList.remove('active');
    }
    localStorage.setItem('arsip_view', mode);
}

if (btnGallery && btnList) {
    btnGallery.addEventListener('click', () => setView('gallery'));
    btnList.addEventListener('click', () => setView('list'));
    if (localStorage.getItem('arsip_view') === 'list') setView('list');
}

const tabs = document.querySelectorAll('.tab-btn');
const searchInput = document.getElementById('searchInput');
const noMatch = document.getElementById('noMatch');
let currentFilter = 'all';

function applyFilter() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const galleryItems = document.querySelectorAll('#galleryGrid .filterable');
    const listItems = document.querySelectorAll('#indexList .filterable');
    let visible = 0;

    galleryItems.forEach((el) => {
        const ok = (currentFilter === 'all' || el.dataset.category === currentFilter)
            && (el.dataset.search || '').includes(q);
        el.style.display = ok ? '' : 'none';
        if (ok) visible++;
    });

    listItems.forEach((el) => {
        const ok = (currentFilter === 'all' || el.dataset.category === currentFilter)
            && (el.dataset.search || '').includes(q);
        el.style.display = ok ? '' : 'none';
    });

    if (noMatch) {
        noMatch.style.display = visible === 0 ? 'block' : 'none';
    }
}

tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        tabs.forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        currentFilter = tab.dataset.filter;
        applyFilter();
    });
});

if (searchInput) {
    searchInput.addEventListener('input', applyFilter);
}

const lightbox = document.getElementById('lightbox');
const lbTitle = document.getElementById('lbTitle');
const lbMedia = document.getElementById('lbMedia');
const lbFilename = document.getElementById('lbFilename');
const lbLink = document.getElementById('lbLink');

function openLightbox(type, url, title, filename, ext) {
    lbTitle.textContent = title;
    lbFilename.textContent = filename;
    lbLink.href = url;
    lbMedia.innerHTML = '';

    if (type === 'image') {
        const img = document.createElement('img');
        img.src = url;
        img.alt = title;
        lbMedia.appendChild(img);
    } else if (type === 'video') {
        const video = document.createElement('video');
        video.controls = true;
        video.autoplay = true;
        video.playsInline = true;
        const src = document.createElement('source');
        src.src = url;
        src.type = 'video/' + (ext || 'mp4');
        video.appendChild(src);
        lbMedia.appendChild(video);
    }

    lightbox.classList.add('open');
}

function closeLightbox() {
    lightbox.classList.remove('open');
    lbMedia.innerHTML = '';
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox();
});
</script>

</body>
</html>
