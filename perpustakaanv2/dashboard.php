<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$totalAnggota = getJumlah('anggota_perpustakaan', "WHERE status_anggota='Aktif'");
$totalBuku = getJumlah('nama_buku');
$totalPinjaman = getJumlah('pinjaman_buku', "WHERE status_pinjaman='Dipinjam'");
$totalDenda = getJumlah('denda', "WHERE status_pembayaran='Belum Lunas'");

// Ambil 5 pinjaman terakhir untuk aktivitas terkini (opsional)
$aktivitasResult = query("SELECT p.*, a.nama_anggota, b.judul_buku FROM pinjaman_buku p 
                         JOIN anggota_perpustakaan a ON p.id_anggota = a.id_anggota 
                         JOIN nama_buku b ON p.id_buku = b.id_buku 
                         ORDER BY p.tanggal_pinjam DESC LIMIT 5");
$aktivitas = fetchAll($aktivitasResult);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* === RESET & BASE === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0c29;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            background-size: 400% 400%;
            animation: gradientBG 18s ease infinite;
            min-height: 100vh;
            color: #ffffff;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* === PARTIKEL CANVAS === */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* === SIDEBAR & MAIN CONTENT === */
        .main-content {
            position: relative;
            z-index: 1;
            margin-left: 0;
            padding: 20px 30px;
            min-height: 100vh;
        }

        @media (min-width: 992px) {
            .main-content {
                margin-left: 250px;
                padding: 30px 40px;
            }
        }

        /* === JUDUL HALAMAN === */
        .page-title {
            font-weight: 700;
            font-size: 2.2rem;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 15px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }
        .page-title i {
            color: #6a82fb;
            margin-right: 12px;
            /* MODIFIED: animasi putaran lambat pada ikon */
            animation: spinSlow 10s linear infinite;
        }
        @keyframes spinSlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* === ANIMASI TEKS GRADIENT & GLOW (MODIFIED) === */
        .gradient-text {
            background: linear-gradient(90deg, #f6d365, #fda085, #f6d365);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientShift 5s ease-in-out infinite;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .glow-text {
            text-shadow: 0 0 20px rgba(106, 130, 251, 0.6), 0 0 40px rgba(106, 130, 251, 0.3);
        }

        /* === KARTU STATISTIK (GLASSMORPHISM) === */
        .stat-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            padding: 20px 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
        }
        /* Efek cahaya di pojok */
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            pointer-events: none;
            border-radius: 50%;
        }
        .stat-card .stat-icon {
            font-size: 2.8rem;
            opacity: 0.7;
            margin-bottom: 8px;
            display: inline-block;
        }
        .stat-card .stat-number {
            font-size: 2.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1.2;
        }
        .stat-card .stat-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.7;
            margin-top: 4px;
        }
        /* Warna spesifik per kartu */
        .stat-card.primary .stat-icon { color: #6a82fb; }
        .stat-card.success .stat-icon { color: #1cc88a; }
        .stat-card.warning .stat-icon { color: #f6c23e; }
        .stat-card.danger .stat-icon { color: #e74a3b; }

        /* === KARTU AKTIVITAS TERKINI === */
        .activity-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px) saturate(160%);
            -webkit-backdrop-filter: blur(12px) saturate(160%);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 24px;
            margin-top: 30px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }
        .activity-card h5 {
            font-weight: 600;
            margin-bottom: 18px;
            opacity: 0.9;
        }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(227, 8, 8, 0.06);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-item .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(207, 0, 0, 0.08);
            color: #ffffff;
        }
        .activity-item .badge-status.dipinjam { background: rgba(246, 194, 62, 0.25); color: #f6c23e; }
        .activity-item .badge-status.dikembalikan { background: rgba(28, 200, 138, 0.25); color: #1cc88a; }

        /* === RESPONSIF === */
        @media (max-width: 576px) {
            .stat-card .stat-number { font-size: 2rem; }
            .stat-card .stat-icon { font-size: 2rem; }
            .page-title { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <!-- === CANVAS PARTIKEL === -->
    <canvas id="particles-canvas"></canvas>

    <!-- === SIDEBAR === -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- === MAIN CONTENT === -->
    <div class="main-content">

        <!-- MODIFIED: tambahan kelas gradient-text dan glow-text, ikon tetap -->
        <div class="page-title animate__animated animate__fadeInDown gradient-text glow-text">
            <i class="fas fa-chart-pie"></i> Dashboard
        </div>

        <!-- STATISTIK KARTU -->
        <div class="row" data-aos="fade-up" data-aos-delay="100">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card primary animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number"><?= $totalAnggota ?></div>
                    <div class="stat-label">Anggota Aktif</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card success animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="stat-icon"><i class="fas fa-book"></i></div>
                    <div class="stat-number"><?= $totalBuku ?></div>
                    <div class="stat-label">Total Buku</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card warning animate__animated animate__fadeInUp animate__delay-3s">
                    <div class="stat-icon"><i class="fas fa-hand-holding"></i></div>
                    <div class="stat-number"><?= $totalPinjaman ?></div>
                    <div class="stat-label">Pinjaman Aktif</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card danger animate__animated animate__fadeInUp animate__delay-4s">
                    <div class="stat-icon"><i class="fas fa-coins"></i></div>
                    <div class="stat-number"><?= $totalDenda ?></div>
                    <div class="stat-label">Denda Belum Lunas</div>
                </div>
            </div>
        </div>

        <!-- AKTIVITAS TERKINI -->
        <!-- MODIFIED: tambahan kelas gradient-text, glow-text, dan AOS fade-right -->
        <div class="activity-card" data-aos="fade-up" data-aos-delay="300">
            <h5 class="gradient-text glow-text" data-aos="fade-right" data-aos-delay="400">
                <i class="fas fa-clock me-2"></i> Aktivitas Terkini
            </h5>
            <?php if (count($aktivitas) > 0): ?>
                <?php foreach ($aktivitas as $a): ?>
                <div class="activity-item">
                    <div>
                        <strong><?= $a['nama_anggota'] ?></strong> 
                        <span class="text-muted" style="opacity:0.6;">meminjam</span>
                        <strong><?= $a['judul_buku'] ?></strong>
                        <span class="badge-status <?= strtolower($a['status_pinjaman']) ?>">
                            <?= $a['status_pinjaman'] ?>
                        </span>
                    </div>
                    <div class="ms-auto text-muted small">
                        <i class="far fa-calendar-alt me-1"></i> <?= $a['tanggal_pinjam'] ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Belum ada aktivitas peminjaman.</p>
            <?php endif; ?>
        </div>

    </div>

    <!-- === SCRIPTS === -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>

    <script>
        // Inisialisasi AOS
        AOS.init({
            once: true,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // === PARTIKEL SEDERHANA (BINTANG & KONEKSI) ===
        (function() {
            const canvas = document.getElementById('particles-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const NUM_PARTICLES = 60;

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.size = Math.random() * 2 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.3;
                    this.speedY = (Math.random() - 0.5) * 0.3;
                    this.opacity = Math.random() * 0.5 + 0.15;
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x < 0 || this.x > width) this.speedX *= -1;
                    if (this.y < 0 || this.y > height) this.speedY *= -1;
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
                    ctx.fill();
                }
            }

            for (let i = 0; i < NUM_PARTICLES; i++) {
                particles.push(new Particle());
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                // Garis koneksi
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx*dx + dy*dy);
                        if (dist < 120) {
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.06 * (1 - dist/120)})`;
                            ctx.lineWidth = 0.6;
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }
            animate();
        })();
    </script>

</body>
</html>