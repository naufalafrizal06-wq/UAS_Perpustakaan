<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = escape($_POST['password']);
    
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = query($sql);
    if (mysqli_num_rows($result) == 1) {
        $user = fetchOne($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Modern</title>
    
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0c29;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            position: relative;
            overflow: hidden;
        }

        /* === ANIMASI GRADIEN BERGERAK === */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* === PARTIKEL (BINTANG JATUH) === */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* === CONTAINER LOGIN === */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 0 20px;
        }

        /* === CARD GLASSMORPHISM === */
        .card-glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05) inset;
            padding: 40px 30px;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .card-glass:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 40px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.1) inset;
        }

        /* === HEADER === */
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header .icon {
            font-size: 3.5rem;
            color: #fff;
            text-shadow: 0 0 20px rgba(100, 200, 255, 0.4);
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .login-header h3 {
            color: #fff;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 10px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .login-header p {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* === INPUT GROUP === */
        .input-group-custom {
            position: relative;
            margin-bottom: 24px;
        }
        .input-group-custom .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.4);
            font-size: 1.1rem;
            transition: 0.3s;
            z-index: 2;
        }
        .input-group-custom input {
            width: 100%;
            padding: 14px 20px 14px 50px;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: 0.3s ease;
            backdrop-filter: blur(4px);
        }
        .input-group-custom input::placeholder {
            color: rgba(255,255,255,0.35);
            font-weight: 300;
        }
        .input-group-custom input:focus {
            border-color: #6a82fb;
            background: rgba(255,255,255,0.1);
            box-shadow: 0 0 0 4px rgba(106, 130, 251, 0.2);
        }
        .input-group-custom input:focus + .input-icon {
            color: #6a82fb;
        }

        /* === BUTTON === */
        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #6a82fb, #fc5c7d);
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            transition: 0.3s ease;
            box-shadow: 0 8px 25px rgba(106, 130, 251, 0.3);
            position: relative;
            overflow: hidden;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 35px rgba(106, 130, 251, 0.5);
        }
        .btn-login:active {
            transform: scale(0.98);
        }
        .btn-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.5s;
            pointer-events: none;
        }
        .btn-login:hover::after {
            opacity: 1;
        }

        /* === ERROR ALERT === */
        .alert-custom {
            background: rgba(255, 70, 70, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 70, 70, 0.3);
            color: #ff6b6b;
            border-radius: 14px;
            padding: 12px 18px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-custom i {
            font-size: 1.2rem;
        }

        /* === FOOTER === */
        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
        }
        .login-footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
        }
        .login-footer a:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        /* === RESPONSIF === */
        @media (max-width: 480px) {
            .card-glass { padding: 30px 20px; }
            .login-header .icon { font-size: 2.8rem; }
        }
    </style>
</head>
<body>

    <!-- === CANVAS PARTIKEL === -->
    <canvas id="particles-canvas"></canvas>

    <!-- === WRAPPER LOGIN === -->
    <div class="login-wrapper">
        <div class="card-glass animate__animated animate__fadeInUp" data-aos="flip-up" data-aos-duration="1000">
            
            <!-- HEADER -->
            <div class="login-header">
                <div class="icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Perpustakaan Digital</h3>
                <p>Masuk untuk mengakses koleksi & layanan</p>
            </div>

            <!-- ERROR -->
            <?php if ($error): ?>
                <div class="alert alert-custom animate__animated animate__shakeX animate__faster mb-4">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form method="POST">
                <div class="input-group-custom">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" placeholder="Username" required autocomplete="username">
                </div>
                <div class="input-group-custom">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-arrow-right-to-bracket me-2"></i> Masuk
                </button>
            </form>

            <!-- FOOTER -->
            <div class="login-footer">
                <span>Belum punya akun? <a href="#">Hubungi Admin</a></span>
                <br>
                <small>&copy; 2026 Perpustakaan</small>
            </div>
        </div>
    </div>

    <!-- === SCRIPTS === -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS
        AOS.init({
            once: true,
            mirror: false,
        });

        // === PARTIKEL SEDERHANA (BINTANG BERGERAK) ===
        (function() {
            const canvas = document.getElementById('particles-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const NUM_PARTICLES = 80;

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
                    this.size = Math.random() * 2.5 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.4;
                    this.speedY = (Math.random() - 0.5) * 0.4;
                    this.opacity = Math.random() * 0.6 + 0.2;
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
                // Gambar garis antar partikel yang berdekatan
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx*dx + dy*dy);
                        if (dist < 150) {
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.08 * (1 - dist/150)})`;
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