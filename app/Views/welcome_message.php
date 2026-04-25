<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Silvy Konveksi</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
            /* Gradient Pink Modern (Mirip referensi tapi Pink) */
            background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #ffd1ff, #fbc2eb);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white;
            position: relative;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Navbar Transparan */
        .navbar {
            padding: 1.5rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            margin-left: 20px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-container {
            height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 20px;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .hero-desc {
            font-size: 1rem;
            max-width: 600px;
            margin-bottom: 40px;
            line-height: 1.6;
            opacity: 0.8;
        }

        /* Tombol Putih (Sesuai Referensi) */
        .btn-white {
            background-color: white;
            color: #ff4d88;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            border: none;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .btn-white:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            background-color: #fff0f6;
            color: #d63384;
        }

        /* Dekorasi Gelombang (Waves) di Bawah */
        .waves-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 1;
        }

        .waves-container svg {
            position: relative;
            display: block;
            width: calc(130% + 1.3px);
            height: 300px;
        }

        .waves-container .shape-fill {
            fill: rgba(255, 255, 255, 0.2);
            /* Transparan putih */
        }

        /* Abstract Circles (Hiasan Latar Belakang) */
        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            z-index: 0;
        }

        .c1 {
            width: 300px;
            height: 300px;
            top: -50px;
            right: -50px;
        }

        .c2 {
            width: 500px;
            height: 500px;
            bottom: -100px;
            left: -100px;
        }

        .c3 {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 20%;
            opacity: 0.5;
        }
    </style>
</head>

<body>

    <!-- 1. NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-scissors"></i> Silvy Konveksi
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/publik/katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION -->
    <div class="container hero-container">
        <div class="row w-100">
            <div class="col-lg-8">
                <h2 class="hero-subtitle">Fashion Berkualitas Tinggi</h2>
                <h1 class="hero-title">Welcome<br>To Silvy Konveksi</h1>
                <p class="hero-desc">
                    Kami menyediakan jasa jahit profesional untuk Gamis, Kemeja, dan berbagai kebutuhan fashion Anda.
                    Dibuat dengan bahan premium dan ketelitian tinggi untuk kenyamanan Anda.
                </p>

                <div class="d-flex gap-3">
                    <a href="/customer/area" class="btn btn-white">
                        Lihat Katalog
                    </a>
                    <!-- Tombol Outline (Transparan) -->
                    <a href="https://wa.me/6285762436530" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold" style="border-width: 2px;">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. DEKORASI BACKGROUND -->
    <!-- Lingkaran Transparan -->
    <div class="circle c1"></div>
    <div class="circle c2"></div>
    <div class="circle c3"></div>

    <!-- Gelombang SVG (Waves) -->
    <div class="waves-container">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <!-- Gelombang 1 -->
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                fill="rgba(255,255,255,0.1)"></path>
            <!-- Gelombang 2 -->
            <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                fill="rgba(255,255,255,0.2)"></path>
        </svg>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>