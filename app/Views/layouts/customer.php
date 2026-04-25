<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Area - Silvy Konveksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9f9f9;
        }

        /* Navbar Pink */
        .navbar-custom {
            background-color: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }

        .brand-text {
            color: #ff4d88;
            font-weight: 700;
            font-size: 1.3rem;
        }

        .nav-link {
            color: #555;
            font-weight: 500;
            margin-left: 20px;
        }

        .nav-link:hover {
            color: #ff4d88;
        }

        .btn-logout {
            background: #ffe6f0;
            color: #ff4d88;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #ff4d88;
            color: white;
        }
    </style>
</head>

<body>

    <!-- NAVBAR ATAS (Beda dengan Sidebar Admin) -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand brand-text" href="#">
                <i class="bi bi-scissors"></i> Silvy Konveksi
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/customer/area">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'customer/custom') ? 'active text-pink fw-bold' : '' ?>" href="/customer/custom">
                            Jahit Custom
                        </a>
                    </li>
                    <li class="nav-item ms-3">
                        <span class="text-muted me-3 small">Halo, <b><?= session()->get('name') ?></b></span>
                        <a href="/logout" class="btn-logout">Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <div style="margin-top: 100px;">
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>