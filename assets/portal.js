/**
 * KONFIGURASI IDENTITAS MAHASISWA
 * Ubah data di bawah ini sesuai nama, NIM, dan kelas kamu sebelum deploy ke Vercel.
 */
const STUDENT_PROFILE = {
    name: 'Mahesa Waskita',
    initials: 'Esaa',
    nim: '2390343067',
    kelas: 'RJ23D',
    course: 'Jaringan Cerdas Multimedia',
    semester: 'UAS 2026'
};

/**
 * DAFTAR 11 PROJECT PRAKTIKUM
 */
const PROJECTS = [
    {
        number: '01',
        title: 'Manajemen Aset Multimedia',
        category: 'multimedia',
        categoryLabel: 'Multimedia',
        icon: '🗂️',
        description: 'Aplikasi unggah, pratinjau, pemutar audio, dan pengelolaan aset gambar maupun suara untuk kebutuhan game & web.',
        tech: ['HTML5', 'IndexedDB', 'Media Upload'],
        url: 'project_1/'
    },
    {
        number: '02',
        title: 'AI Network & Server Scanner',
        category: 'ai',
        categoryLabel: 'AI & Jaringan',
        icon: '📡',
        description: 'Pemindai domain untuk mengecek alamat IP, latensi TCP, HTTP status, header server, serta estimasi infrastruktur berbasis aturan AI.',
        tech: ['Vercel API', 'Tailwind CSS', 'Network Scan'],
        url: 'project_2/',
        secondaryUrl: 'project_2/latihan2.html',
        secondaryLabel: 'Latihan 2'
    },
    {
        number: '03',
        title: 'Random AI Quiz Interaktif',
        category: 'game',
        categoryLabel: 'Game & Arcade',
        icon: '🎲',
        description: 'Kuis pilihan ganda 10 soal acak yang terhubung langsung ke Open Trivia DB lengkap dengan penghitung skor real-time.',
        tech: ['JavaScript', 'REST API', 'Tailwind CSS'],
        url: 'project_3/'
    },
    {
        number: '04',
        title: 'Flashcard & Generator Suara AI (TTS)',
        category: 'ai',
        categoryLabel: 'AI & Jaringan',
        icon: '🔊',
        description: 'Sintesis teks-ke-suara (Text-to-Speech) Bahasa Indonesia dengan kartu preset flashcard dan input kalimat bebas.',
        tech: ['Vercel API', 'TTS Audio', 'Web Speech'],
        url: 'project_4/'
    },
    {
        number: '05',
        title: 'Game Vision AI Multi-Target',
        category: 'ai',
        categoryLabel: 'AI & Jaringan',
        icon: '🤖',
        description: 'Permainan deteksi objek menggunakan model Deep Learning MobileNet (TensorFlow.js) langsung di browser.',
        tech: ['TensorFlow.js', 'MobileNet', 'Computer Vision'],
        url: 'project_5/'
    },
    {
        number: '06',
        title: 'Catur Interaktif (vs AI & 2P)',
        category: 'game',
        categoryLabel: 'Game & Arcade',
        icon: '♟️',
        description: 'Permainan catur lengkap dengan 3 tingkat kesulitan AI, mode 2 pemain, rokade, en passant, promosi pion, dan undo.',
        tech: ['Vanilla JS', 'AI Minimax', 'SVG'],
        url: 'project_6/'
    },
    {
        number: '07',
        title: 'WebAmp — Retro Music Player',
        category: 'multimedia',
        categoryLabel: 'Multimedia',
        icon: '🎵',
        description: 'Pemutar musik bergaya klasik Winamp dengan visualizer spektrum audio, equalizer, dan kontrol playlist.',
        tech: ['Web Audio API', 'Canvas', 'Retro UI'],
        url: 'project_7/'
    },
    {
        number: '08',
        title: 'Snake Neon Arcade',
        category: 'game',
        categoryLabel: 'Game & Arcade',
        icon: '🐍',
        description: 'Game arcade klasik Snake dengan tampilan neon modern, efek partikel, skor tertinggi, dan kontrol sentuh responsif.',
        tech: ['HTML5 Canvas', 'Vanilla JS', 'Arcade'],
        url: 'project_8/'
    },
    {
        number: '09',
        title: 'Ruang Kata — TTS 25×25',
        category: 'game',
        categoryLabel: 'Game & Arcade',
        icon: '📝',
        description: 'Teka-teki silang editorial berukuran 25×25 dengan navigasi keyboard penuh, pengecekan otomatis, dan mode gelap/terang.',
        tech: ['Editorial UI', 'Vanilla JS', 'Crossword'],
        url: 'project_9/tts.html'
    },
    {
        number: '10',
        title: 'PRISMSTACK — Crystal Arcade',
        category: 'game',
        categoryLabel: 'Game & Arcade',
        icon: '💎',
        description: 'Game puzzle blok kristal bergaya arcade modern dengan berbagai tema visual (Aurora, Sakura, Ocean) dan animasi halus.',
        tech: ['Canvas 2D', 'Multi-Theme', 'Game Loop'],
        url: 'project_10/PRISMSTACK_Crystal_Arcade.html'
    },
    {
        number: '11',
        title: 'Arsip — Koleksi Multimedia CRUD',
        category: 'multimedia',
        categoryLabel: 'Multimedia',
        icon: '🖼️',
        description: 'Galeri arsip visual editorial untuk foto, video, audio, dan dokumen dengan fitur unggah, ubah, hapus, lightbox, dan filter.',
        tech: ['CRUD', 'IndexedDB', 'Editorial CSS'],
        url: 'project_11/'
    }
];

let activeCategory = 'all';
let toastTimer = null;
let visitedSet = new Set(JSON.parse(localStorage.getItem('uas_visited_projects') || '[]'));

function saveVisited(num) {
    const isNew = !visitedSet.has(num);
    visitedSet.add(num);
    localStorage.setItem('uas_visited_projects', JSON.stringify([...visitedSet]));
    updateExploredMeter();
    if (isNew && visitedSet.size === PROJECTS.length) {
        showToast('🎉 Keren! Semua 11 project sudah kamu jelajahi!');
    }
}

function updateExploredMeter() {
    const count = visitedSet.size;
    const total = PROJECTS.length;
    document.getElementById('exploredCount').textContent = count;
    document.getElementById('exploredTotal').textContent = total;
    document.getElementById('exploredFill').style.width = `${Math.round((count / total) * 100)}%`;
}

function showToast(message) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
}

function initProfile() {
    document.getElementById('studentName').textContent = STUDENT_PROFILE.name;
    document.getElementById('studentInitials').textContent = STUDENT_PROFILE.initials;
    document.getElementById('studentNim').textContent = STUDENT_PROFILE.nim;
    document.getElementById('studentClass').textContent = STUDENT_PROFILE.kelas;
    document.getElementById('studentCourse').textContent = STUDENT_PROFILE.course;
    document.getElementById('studentSemester').textContent = STUDENT_PROFILE.semester;
    document.getElementById('courseBadge').textContent = `${STUDENT_PROFILE.semester} • Praktikum ${STUDENT_PROFILE.course}`;
    document.getElementById('statTotal').textContent = PROJECTS.length;
    document.getElementById('footerYear').textContent = new Date().getFullYear();
    document.getElementById('footerOwner').textContent = STUDENT_PROFILE.name;

    // Update category counts
    const counts = { all: PROJECTS.length, ai: 0, multimedia: 0, game: 0 };
    PROJECTS.forEach((p) => { counts[p.category] = (counts[p.category] || 0) + 1; });
    Object.entries(counts).forEach(([key, val]) => {
        const el = document.querySelector(`[data-count="${key}"]`);
        if (el) el.textContent = val;
    });
}

function renderProjects() {
    const grid = document.getElementById('projectsGrid');
    const emptyState = document.getElementById('emptyState');
    const query = document.getElementById('searchInput').value.trim().toLowerCase();

    const filtered = PROJECTS.filter((p) => {
        const matchCat = activeCategory === 'all' || p.category === activeCategory;
        const haystack = `${p.number} ${p.title} ${p.description} ${p.categoryLabel} ${p.tech.join(' ')}`.toLowerCase();
        const matchSearch = !query || haystack.includes(query);
        return matchCat && matchSearch;
    });

    if (filtered.length === 0) {
        grid.innerHTML = '';
        emptyState.hidden = false;
        return;
    }

    emptyState.hidden = true;
    grid.innerHTML = filtered.map((p) => {
        const isVisited = visitedSet.has(p.number);
        return `
            <article class="card" data-project="${p.number}">
                <div class="card-banner banner-${p.category}">
                    <span class="card-num-badge">#${p.number}</span>
                    <div class="card-status-row">
                        ${isVisited ? '<span class="visited-tag">✓ Dicoba</span>' : ''}
                        <span class="cat-pill cat-${p.category}">${p.categoryLabel}</span>
                    </div>
                </div>

                <div class="card-icon-medallion" aria-hidden="true">${p.icon}</div>

                <div class="card-body">
                    <h3>${p.title}</h3>
                    <p>${p.description}</p>

                    <div class="tech-row">
                        ${p.tech.map((t) => `<span class="tech-chip">${t}</span>`).join('')}
                    </div>

                    <div class="card-actions">
                        <button type="button" class="btn-preview" data-preview="${p.number}">
                            👁 Intip Langsung
                        </button>
                        <a href="${p.url}" class="btn-open" data-visit="${p.number}">
                            Buka ↗
                        </a>
                        ${p.secondaryUrl ? `<a href="${p.secondaryUrl}" class="btn-extra" title="${p.secondaryLabel}">${p.secondaryLabel}</a>` : ''}
                    </div>
                </div>
            </article>
        `;
    }).join('');

    grid.querySelectorAll('[data-preview]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const proj = PROJECTS.find((x) => x.number === btn.dataset.preview);
            if (proj) openPreview(proj);
        });
    });

    grid.querySelectorAll('[data-visit]').forEach((link) => {
        link.addEventListener('click', () => {
            saveVisited(link.dataset.visit);
        });
    });
}

/* Interactive Quick Preview Modal */
const previewOverlay = document.getElementById('previewOverlay');
const previewFrame = document.getElementById('previewFrame');
const previewLoader = document.getElementById('previewLoader');
const previewNum = document.getElementById('previewNum');
const previewTitle = document.getElementById('previewTitle');
const previewOpenFull = document.getElementById('previewOpenFull');

function openPreview(project) {
    saveVisited(project.number);
    renderProjects();

    previewNum.textContent = `#${project.number}`;
    previewTitle.textContent = project.title;
    previewOpenFull.href = project.url;
    previewLoader.classList.remove('hidden');
    previewFrame.src = project.url;

    previewOverlay.classList.add('open');
    previewOverlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closePreview() {
    previewOverlay.classList.remove('open');
    previewOverlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    setTimeout(() => {
        if (!previewOverlay.classList.contains('open')) {
            previewFrame.src = 'about:blank';
        }
    }, 250);
}

previewFrame.addEventListener('load', () => {
    previewLoader.classList.add('hidden');
});

document.getElementById('previewClose').addEventListener('click', closePreview);
previewOverlay.addEventListener('click', (e) => {
    if (e.target === previewOverlay) closePreview();
});

document.getElementById('previewReload').addEventListener('click', () => {
    previewLoader.classList.remove('hidden');
    previewFrame.src = previewFrame.src;
});

/* Surprise Me! Random Project Picker */
function pickRandomProject() {
    activeCategory = 'all';
    document.getElementById('searchInput').value = '';
    document.querySelectorAll('#filterPills .tab').forEach((b) => {
        b.classList.toggle('active', b.dataset.category === 'all');
    });
    renderProjects();

    const chosen = PROJECTS[Math.floor(Math.random() * PROJECTS.length)];
    const card = document.querySelector(`.card[data-project="${chosen.number}"]`);
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.classList.add('is-picked');
        showToast(`🎲 Terpilih: #${chosen.number} ${chosen.title}`);
        setTimeout(() => {
            card.classList.remove('is-picked');
            openPreview(chosen);
        }, 700);
    }
}

document.getElementById('surpriseBtn').addEventListener('click', pickRandomProject);
document.getElementById('heroRandomBtn').addEventListener('click', pickRandomProject);

/* Interactive 3D Tilt on Student ID Pass */
function initIdPassTilt() {
    const card = document.getElementById('idPassCard');
    if (!card || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const rotateY = ((x / rect.width) - 0.5) * 14;
        const rotateX = ((y / rect.height) - 0.5) * -14;

        card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)`;
        card.style.setProperty('--mx', `${(x / rect.width) * 100}%`);
        card.style.setProperty('--my', `${(y / rect.height) * 100}%`);
    });

    card.addEventListener('mouseleave', () => {
        card.style.transform = 'rotateX(0deg) rotateY(0deg)';
    });
}

/* Soft Cursor Aura */
function initCursorAura() {
    const aura = document.getElementById('cursorAura');
    if (!aura || window.matchMedia('(pointer: coarse)').matches) return;

    window.addEventListener('mousemove', (e) => {
        aura.style.opacity = '1';
        aura.style.left = `${e.clientX}px`;
        aura.style.top = `${e.clientY}px`;
    }, { passive: true });
}

/* Theme Toggle (Light Warm Ivory Default + Deep Obsidian Dark) */
function initTheme() {
    const saved = localStorage.getItem('portal_theme_v2') || 'light';
    applyTheme(saved);

    document.getElementById('themeToggle').addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem('portal_theme_v2', next);
    });
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.getElementById('themeIcon').textContent = theme === 'dark' ? '☀️' : '🌙';
}

/* Filter, Search & Keyboard Shortcuts */
document.querySelectorAll('#filterPills .tab').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#filterPills .tab').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        activeCategory = btn.dataset.category;
        renderProjects();
    });
});

document.getElementById('searchInput').addEventListener('input', renderProjects);

document.getElementById('resetFilterBtn').addEventListener('click', () => {
    activeCategory = 'all';
    document.getElementById('searchInput').value = '';
    document.querySelectorAll('#filterPills .tab').forEach((b) => {
        b.classList.toggle('active', b.dataset.category === 'all');
    });
    renderProjects();
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && previewOverlay.classList.contains('open')) {
        closePreview();
    } else if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && !previewOverlay.classList.contains('open')) {
        e.preventDefault();
        document.getElementById('searchInput').focus();
    }
});

initProfile();
initTheme();
updateExploredMeter();
renderProjects();
initIdPassTilt();
initCursorAura();
