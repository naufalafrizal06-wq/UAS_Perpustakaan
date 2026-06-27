<!-- ============================================================ -->
<!-- SIDEBAR BARU – Lebih animatif, kreatif, dan tetap fungsional -->
<!-- ============================================================ -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top sidebar-glass" id="mainSidebar">
    <div class="container-fluid flex-column align-items-start">

        <!-- Brand dengan gradien dan glow -->
        <a class="navbar-brand brand-glow" href="dashboard.php">
            <i class="fas fa-book-open me-2"></i> Perpustakaan
        </a>

        <!-- Toggler untuk mobile -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarNav" 
                aria-controls="sidebarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse w-100" id="sidebarNav">
            <ul class="navbar-nav flex-column w-100 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="anggota.php">
                        <i class="fas fa-users me-2"></i> Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kategori.php">
                        <i class="fas fa-tags me-2"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="buku.php">
                        <i class="fas fa-book me-2"></i> Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pinjaman.php">
                        <i class="fas fa-hand-holding me-2"></i> Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="denda.php">
                        <i class="fas fa-coins me-2"></i> Denda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="petugas.php">
                        <i class="fas fa-user-tie me-2"></i> Petugas
                    </a>
                </li>
                <!-- Spacer untuk mendorong logout ke bawah -->
                <li class="nav-item flex-grow-1"></li>
                <li class="nav-item">
                    <a class="nav-link logout-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Spacer untuk konten di mobile -->
<div class="sidebar-spacer"></div>

<!-- ============================================================ -->
<!-- CSS LENGKAP UNTUK SIDEBAR BARU                                -->
<!-- ============================================================ -->
<style>
    /* ---------- VARIABEL WARNA ---------- */
    :root {
        --glass-bg: rgba(15, 12, 41, 0.75);
        --glass-border: rgba(255, 255, 255, 0.08);
        --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        --primary-glow: #6a82fb;
        --secondary-glow: #fc5c7d;
        --gradient-brand: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        --gradient-hover: linear-gradient(90deg, #6a82fb, #fc5c7d);
    }

    /* ---------- SIDEBAR UTAMA ---------- */
    .sidebar-glass {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(16px) saturate(180%);
        -webkit-backdrop-filter: blur(16px) saturate(180%);
        border-right: 1px solid var(--glass-border);
        box-shadow: var(--glass-shadow);
        transition: all 0.3s ease;
        padding: 1rem 0.5rem;
    }

    /* Pada layar besar (≥992px) sidebar menjadi vertikal penuh */
    @media (min-width: 992px) {
        .sidebar-glass {
            width: 270px;
            height: 100vh;
            top: 0;
            left: 0;
            flex-direction: column;
            align-items: flex-start;
            padding: 1.5rem 0.8rem;
            overflow-y: auto;
        }
        .sidebar-glass .container-fluid {
            flex-direction: column;
            align-items: flex-start;
            padding: 0;
        }
        .sidebar-glass .navbar-collapse {
            width: 100%;
        }
        .sidebar-glass .navbar-nav {
            width: 100%;
            flex-direction: column;
            gap: 0.2rem;
        }
        .sidebar-glass .nav-item {
            width: 100%;
        }
        .sidebar-glass .nav-link {
            padding: 0.7rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-glass .navbar-brand {
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
            padding-left: 0.5rem;
        }
        /* Spacer untuk mobile tetap ada, di desktop disembunyikan */
        .sidebar-spacer {
            display: none;
        }
        /* Konten utama bergeser ke kanan */
        .main-content {
            margin-left: 270px;
            padding: 20px 30px;
        }
    }

    /* ---------- BRAND DENGAN GRADIENT & GLOW ---------- */
    .brand-glow {
        font-weight: 700;
        background: var(--gradient-brand);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
        text-shadow: 0 0 20px rgba(253, 160, 133, 0.3);
        letter-spacing: 0.5px;
        transition: text-shadow 0.3s ease;
    }
    .brand-glow:hover {
        text-shadow: 0 0 30px rgba(253, 160, 133, 0.6), 0 0 60px rgba(106, 130, 251, 0.3);
    }
    .brand-glow i {
        color: #fda085;
        text-shadow: 0 0 15px rgba(253, 160, 133, 0.5);
        animation: spinSlow 12s linear infinite;
    }
    @keyframes spinSlow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* ---------- LINK NAVIGASI ---------- */
    .sidebar-glass .nav-link {
        color: rgba(255, 255, 255, 0.75) !important;
        font-weight: 500;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        border-radius: 12px;
        padding: 0.7rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }
    /* Efek latar belakang gradien pada hover */
    .sidebar-glass .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--gradient-hover);
        opacity: 0.15;
        transition: left 0.4s ease;
        border-radius: 12px;
        z-index: -1;
    }
    .sidebar-glass .nav-link:hover::before {
        left: 0;
    }
    .sidebar-glass .nav-link:hover {
        color: #ffffff !important;
        transform: translateX(6px) scale(1.02);
        text-shadow: 0 0 10px rgba(106, 130, 251, 0.3);
    }
    /* Ikon bergerak saat hover */
    .sidebar-glass .nav-link i {
        transition: transform 0.3s ease, color 0.3s ease;
        width: 1.4rem;
        text-align: center;
        color: rgba(255, 255, 255, 0.6);
    }
    .sidebar-glass .nav-link:hover i {
        transform: rotate(8deg) scale(1.1);
        color: #fda085;
    }

    /* ---------- LINK AKTIF ---------- */
    .sidebar-glass .nav-link.active {
        background: rgba(106, 130, 251, 0.15);
        border: 1px solid rgba(106, 130, 251, 0.25);
        color: #ffffff !important;
        box-shadow: 0 0 20px rgba(106, 130, 251, 0.1);
    }
    .sidebar-glass .nav-link.active i {
        color: #fda085;
        text-shadow: 0 0 12px rgba(253, 160, 133, 0.4);
    }
    /* Indikator garis di samping kiri link aktif */
    .sidebar-glass .nav-link.active::after {
        content: '';
        position: absolute;
        left: 0;
        top: 15%;
        height: 70%;
        width: 4px;
        background: var(--gradient-hover);
        border-radius: 0 4px 4px 0;
        box-shadow: 0 0 12px rgba(106, 130, 251, 0.4);
    }

    /* ---------- LOGOUT LINK KHUSUS ---------- */
    .sidebar-glass .logout-link {
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        margin-top: 0.5rem;
        padding-top: 0.8rem;
        color: rgba(255, 100, 100, 0.7) !important;
    }
    .sidebar-glass .logout-link:hover {
        color: #ff6b6b !important;
        background: rgba(255, 100, 100, 0.08);
    }
    .sidebar-glass .logout-link i {
        color: rgba(255, 100, 100, 0.6);
    }
    .sidebar-glass .logout-link:hover i {
        color: #ff6b6b;
        transform: rotate(-10deg) scale(1.1);
    }

    /* ---------- TOGGLER (mobile) ---------- */
    .navbar-toggler {
        border: none;
        padding: 0.3rem 0.6rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        transition: background 0.3s;
    }
    .navbar-toggler:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    .navbar-toggler-icon {
        filter: drop-shadow(0 0 4px rgba(255,255,255,0.2));
    }

    /* ---------- RESPONSIVE (mobile) ---------- */
    @media (max-width: 991.98px) {
        .sidebar-glass {
            background: rgba(15, 12, 41, 0.9) !important;
            backdrop-filter: blur(12px);
            padding: 0.5rem 1rem;
        }
        .sidebar-glass .navbar-nav {
            padding: 0.5rem 0;
        }
        .sidebar-glass .nav-link {
            padding: 0.6rem 1rem;
            border-radius: 8px;
        }
        .sidebar-glass .nav-link.active::after {
            display: none; /* hilangkan indikator di mobile agar rapi */
        }
        .sidebar-spacer {
            height: 70px; /* ruang untuk navbar fixed */
        }
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
        .brand-glow {
            font-size: 1.3rem;
        }
    }

    /* ---------- SCROLLBAR SIDEBAR (optional) ---------- */
    .sidebar-glass::-webkit-scrollbar {
        width: 3px;
    }
    .sidebar-glass::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidebar-glass::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
    }
    .sidebar-glass::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.25);
    }
</style>

<!-- ============================================================ -->
<!-- SCRIPT UNTUK MENANDAI LINK AKTIF SECARA OTOMATIS             -->
<!-- ============================================================ -->
<script>
    (function() {
        // Ambil path halaman saat ini (misal: /perpustakaan/dashboard.php)
        const currentPath = window.location.pathname;
        const currentPage = currentPath.split('/').pop().toLowerCase();

        // Daftar pemetaan nama file ke href link (sesuaikan jika ada subfolder)
        const menuMap = {
            'dashboard.php': 'dashboard.php',
            'anggota.php': 'anggota.php',
            'kategori.php': 'kategori.php',
            'buku.php': 'buku.php',
            'pinjaman.php': 'pinjaman.php',
            'denda.php': 'denda.php',
            'petugas.php': 'petugas.php',
            'logout.php': 'logout.php'
        };

        // Cari semua link di sidebar
        document.querySelectorAll('#mainSidebar .nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href) {
                const fileName = href.split('/').pop().toLowerCase();
                // Jika nama file sama dengan halaman saat ini, tambahkan class 'active'
                if (fileName === currentPage) {
                    link.classList.add('active');
                } else {
                    // Hapus active dari link lain (agar hanya satu yang aktif)
                    link.classList.remove('active');
                }
            }
        });

        // Jika tidak ada yang aktif (misal halaman index), aktifkan dashboard
        const hasActive = document.querySelector('#mainSidebar .nav-link.active');
        if (!hasActive) {
            const dashboardLink = document.querySelector('#mainSidebar .nav-link[href*="dashboard.php"]');
            if (dashboardLink) dashboardLink.classList.add('active');
        }
    })();
</script>