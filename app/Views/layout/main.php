<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f5fb;
        }

        .sidebar {
            background-color: #fff0f6;
            min-height: 100vh;
        }

        .sidebar .nav-link {
            color: #e83e8c;
            font-weight: 500;
        }

        .sidebar .nav-link.active {
            background-color: #fcd3e5;
            border-radius: 8px;
        }

        .topbar {
            background-color: #fff;
            padding: 1rem 2rem;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-pink {
            background-color: #e83e8c;
            color: #fff;
        }

        .btn-pink:hover {
            background-color: #d63384;
        }

        .product-card {
            background-color: #fff;
            border: 1px solid #f0f0f0;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(232, 62, 140, 0.2);
        }

        .product-card img {
            background-color: #ffe6f0;
            height: 150px;
            width: 100%;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .product-card .card-body {
            padding: 0.8rem 1rem;
        }

        .product-card .btn {
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <?php $active = $active ?? ''; // Default supaya nggak error 
    ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-3">
                <h5 class="mb-4">Silvy Konveksi</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link <?= ($active == 'dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link <?= ($active == 'katalog') ? 'active' : '' ?>" href="<?= base_url('katalog') ?>">Kelola Katalog</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link <?= ($active == 'pesanan') ? 'active' : '' ?>" href="<?= base_url('pesanan') ?>">Kelola Pesanan</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link <?= ($active == 'stok') ? 'active' : '' ?>" href="<?= base_url('stok') ?>">Kelola Stok Bahan</a>
                    </li>
                </ul>
                <a href="<?= base_url('logout') ?>" class="text-danger mt-4 d-block">Keluar</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>