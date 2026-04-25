<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silvy Konveksi - Admin</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fff;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #fff;
            border-right: 1px solid #f0f0f0;
            padding: 20px;
            z-index: 100;
        }

        .brand-title {
            color: #ff4d88;
            /* Pink Silvy */
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-subtitle {
            color: #888;
            font-size: 0.8rem;
            margin-bottom: 30px;
            padding-left: 35px;
            /* Luruskan dengan teks Silvy */
        }

        .nav-link {
            color: #666;
            font-weight: 500;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }

        .nav-link:hover {
            background-color: #fff5f9;
            color: #ff4d88;
        }

        /* Active State seperti di gambar (Pink background, text pink) */
        .nav-link.active {
            background-color: #ffe6f0;
            color: #ff3377;
            font-weight: 600;
        }

        .nav-link i {
            font-size: 1.1rem;
        }

        /* --- CONTENT AREA --- */
        .main-content {
            margin-left: 250px;
            /* Geser konten ke kanan */
            padding: 20px;
            min-height: 100vh;
            background-color: #fff;
            /* Header area putih */
        }

        .content-container {
            background-color: #FFEDF3;
            /* Background Pink Lembut seperti di gambar */
            border-radius: 20px;
            padding: 30px;
            min-height: 85vh;
        }

        /* --- HEADER --- */
        .top-header {
            display: flex;
            justify-content: flex-end;
            padding-bottom: 15px;
        }

        .btn-logout {
            color: #ff4d88;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            color: #d63384;
        }

        /* --- UTILITY COLORS --- */
        .text-pink {
            color: #ff4d88;
        }

        .bg-purple-soft {
            background-color: #f3e5f5;
        }

        .text-purple {
            color: #9c27b0;
        }

        .bg-green-soft {
            background-color: #e8f5e9;
        }

        .text-green {
            color: #2e7d32;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <!-- Logo Area -->
        <div class="brand-title">
            <img src="https://ui-avatars.com/api/?name=S&background=ff4d88&color=fff&size=24&rounded=true" alt="Logo">
            Silvy Konveksi
        </div>
        <div class="brand-subtitle">Admin Panel</div>

        <!-- Menu -->
        <nav class="nav flex-column">
            <!-- Dashboard -->
            <a class="nav-link <?= (str_contains(uri_string(), 'dashboard')) ? 'active' : '' ?>" href="/admin/dashboard">
                <i class="bi bi-house-door<?= (str_contains(uri_string(), 'dashboard')) ? '-fill' : '' ?>"></i>
                Dashboard
            </a>

            <!-- Katalog -->
            <a class="nav-link <?= (str_contains(uri_string(), 'katalog')) ? 'active' : '' ?>" href="/admin/katalog">
                <i class="bi bi-bag<?= (str_contains(uri_string(), 'katalog')) ? '-fill' : '' ?>"></i>
                Kelola Katalog
            </a>

            <!-- Pesanan -->
            <a class="nav-link <?= (str_contains(uri_string(), 'pesanan')) ? 'active' : '' ?>" href="/admin/pesanan">
                <i class="bi bi-wallet2"></i>
                Kelola Pesanan
            </a>

            <!-- Stok -->
            <a class="nav-link <?= (str_contains(uri_string(), 'bahan')) ? 'active' : '' ?>" href="/admin/bahan">
                <i class="bi bi-box-seam<?= (str_contains(uri_string(), 'bahan')) ? '-fill' : '' ?>"></i>
                Kelola Stok Bahan
            </a>

            <!-- Data Penjahit -->
            <a class="nav-link <?= (str_contains(uri_string(), 'penjahit')) ? 'active' : '' ?>" href="/admin/penjahit">
                <i class="bi bi-person-badge<?= (str_contains(uri_string(), 'penjahit')) ? '-fill' : '' ?>"></i>
                Daftar Penjahit
            </a>

            <!-- Distribusi Bahan ke Penjahit(karyawan) -->
            <a class="nav-link <?= (str_contains(uri_string(), 'distribusi')) ? 'active' : '' ?>" href="/admin/distribusi">
                <i class="bi bi-archive<?= (str_contains(uri_string(), 'distribusi')) ? '-fill' : '' ?>"></i>
                Distribusi
            </a>
            <li class="nav-item">
                <a class="nav-link <?= (str_contains(uri_string(), 'laporan')) ? 'active' : '' ?>" href="/admin/laporan">
                    <i class="bi bi-printer me-2"></i> Laporan
                </a>
            </li>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Top Header (Tombol Keluar) -->
        <div class="top-header">
            <a href="/logout" class="btn-logout">
                getout <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>

        <!-- Pink Background Area -->
        <div class="content-container">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Logic untuk Tombol Hapus (Konfirmasi)
        // Cari semua elemen yang punya class 'btn-delete-confirm'
        document.addEventListener('click', function(e) {
            if (e.target && e.target.closest('.btn-delete-confirm')) {
                e.preventDefault(); // Cegah pindah halaman langsung

                const link = e.target.closest('.btn-delete-confirm').getAttribute('href');
                const namaItem = e.target.closest('.btn-delete-confirm').getAttribute('data-name');

                Swal.fire({
                    title: 'Hapus Data?',
                    text: "Data " + (namaItem || "ini") + " akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff4d88', // Warna Pink Silvy
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    background: '#fff0f6', // Background pink muda
                    color: '#333'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = link; // Lanjut ke link hapus
                    }
                })
            }
        });

        // 2. Logic untuk Pesan Sukses (Flashdata)
        // Kita akan panggil ini nanti dari Controller
        <?php if (session()->getFlashdata('sukses')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('sukses'); ?>',
                confirmButtonColor: '#ff4d88',
                timer: 3000
            })
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?= session()->getFlashdata('error'); ?>',
                confirmButtonColor: '#ff4d88'
            })
        <?php endif; ?>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>