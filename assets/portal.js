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
        categoryLabel: 'Game & Interaktif',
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
        categoryLabel: 'Game & Interaktif',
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
        categoryLabel: 'Game & Interaktif',
        icon: '🐍',
        description: 'Game arcade klasik Snake dengan tampilan neon modern, efek partikel, skor tertinggi, dan kontrol sentuh responsif.',
        tech: ['HTML5 Canvas', 'Vanilla JS', 'Arcade'],
        url: 'project_8/'
    },
    {
        number: '09',
        title: 'Ruang Kata — TTS 25×25',
        category: 'game',
        categoryLabel: 'Game & Interaktif',
        icon: '📝',
        description: 'Teka-teki silang editorial berukuran 25×25 dengan navigasi keyboard penuh, pengecekan otomatis, dan mode gelap/terang.',
        tech: ['Editorial UI', 'Vanilla JS', 'Crossword'],
        url: 'project_9/tts.html'
    },
    {
        number: '10',
        title: 'PRISMSTACK — Crystal Arcade',
        category: 'game',
        categoryLabel: 'Game & Interaktif',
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

function initProfile() {
    document.getElementById('studentName').textContent = STUDENT_PROFILE.name;
    document.getElementById('studentInitials').textContent = STUDENT_PROFILE.initials;
    document.getElementById('studentNim').textContent = STUDENT_PROFILE.nim;
    document.getElementById('studentClass').textContent = STUDENT_PROFILE.kelas;
    document.getElementById('studentCourse').textContent = STUDENT_PROFILE.course;
    document.getElementById('studentSemester').textContent = STUDENT_PROFILE.semester;
    document.getElementById('courseBadge').textContent = `UAS • Praktikum ${STUDENT_PROFILE.course}`;
    document.getElementById('statTotal').textContent = PROJECTS.length;
    document.getElementById('footerYear').textContent = new Date().getFullYear();
    document.getElementById('footerOwner').textContent = STUDENT_PROFILE.name;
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
    grid.innerHTML = filtered.map((p) => `
        <article class="card">
            <div class="card-top">
                <div class="card-icon-wrap">
                    <div class="card-icon" aria-hidden="true">${p.icon}</div>
                    <span class="project-num">PROJECT ${p.number}</span>
                </div>
                <span class="cat-badge cat-${p.category}">${p.categoryLabel}</span>
            </div>

            <h3>${p.title}</h3>
            <p>${p.description}</p>

            <div class="tech-list">
                ${p.tech.map((t) => `<span class="tech-tag">${t}</span>`).join('')}
            </div>

            <div class="card-actions">
                <a href="${p.url}" class="btn-primary">Buka Project &rarr;</a>
                ${p.secondaryUrl ? `<a href="${p.secondaryUrl}" class="btn-secondary">${p.secondaryLabel}</a>` : ''}
            </div>
        </article>
    `).join('');
}

function initTheme() {
    const saved = localStorage.getItem('portal_theme') || 'dark';
    applyTheme(saved);

    document.getElementById('themeToggle').addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem('portal_theme', next);
    });
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.getElementById('themeIcon').textContent = theme === 'dark' ? '☀️' : '🌙';
}

document.querySelectorAll('#filterPills .pill').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#filterPills .pill').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        activeCategory = btn.dataset.category;
        renderProjects();
    });
});

document.getElementById('searchInput').addEventListener('input', renderProjects);

document.getElementById('resetFilterBtn').addEventListener('click', () => {
    activeCategory = 'all';
    document.getElementById('searchInput').value = '';
    document.querySelectorAll('#filterPills .pill').forEach((b) => {
        b.classList.toggle('active', b.dataset.category === 'all');
    });
    renderProjects();
});

initProfile();
initTheme();
renderProjects();
