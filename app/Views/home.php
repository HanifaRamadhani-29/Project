<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Styling Header */
    .portfolio-header {
        background: linear-gradient(135deg, #fff0f6 0%, #fff 100%);
        padding: 3rem 1rem;
        border-radius: 0 0 30px 30px;
        margin-bottom: 2rem;
    }

    /* Tombol Filter Kategori */
    .filter-btn {
        border: 1px solid #ff4d88;
        color: #ff4d88;
        background: white;
        padding: 8px 20px;
        border-radius: 50px;
        margin: 5px;
        transition: all 0.3s;
        font-weight: 500;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #ff4d88;
        color: white;
        box-shadow: 0 4px 10px rgba(255, 77, 136, 0.3);
    }

    /* Card Portfolio */
    .card-portfolio {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        background: white;
        height: 100%;
        position: relative;
    }

    .card-portfolio:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .portfolio-img {
        height: 300px;
        /* Gambar lebih tinggi agar detail terlihat */
        width: 100%;
        object-fit: cover;
        background-color: #f8f9fa;
    }

    .badge-custom {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.9);
        color: #ff4d88;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    .price-tag {
        color: #666;
        font-size: 0.9rem;
    }

    .price-value {
        color: #ff4d88;
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>

<!-- HEADER SECTION -->
<div class="portfolio-header text-center">
    <h1 class="fw-bold" style="color: #333;">Galeri Hasil Jahitan</h1>
    <p class="text-muted mx-auto" style="max-width: 600px;">
        Kumpulan model busana yang pernah kami kerjakan. Jadikan referensi untuk pesanan jahit custom Anda di Silvy Konveksi.
    </p>

    <!-- Filter Buttons (Otomatis muncul sesuai kategori di database) -->
    <div class="mt-4 d-flex flex-wrap justify-content-center">
        <button class="filter-btn active" onclick="filterKatalog('all')">Semua</button>
        <?php if (!empty($kategori_list)): ?>
            <?php foreach ($kategori_list as $kat): ?>
                <?php if (!empty($kat)): ?>
                    <button class="filter-btn" onclick="filterKatalog('<?= esc($kat) ?>')">
                        <?= esc($kat) ?>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- GRID PORTFOLIO -->
<div class="container mb-5">
    <div class="row g-4" id="katalog-container">

        <?php if (!empty($katalog)): ?>
            <?php foreach ($katalog as $p): ?>
                <!-- Tambahkan class kategori untuk filtering -->
                <div class="col-md-4 col-sm-6 item-katalog" data-kategori="<?= esc($p['kategori']) ?>">
                    <div class="card-portfolio shadow-sm">

                        <!-- Label Referensi -->
                        <div class="badge-custom">
                            <i class="bi bi-scissors"></i> Jahit Custom
                        </div>

                        <!-- Gambar Produk -->
                        <?php if (!empty($p['gambar'])): ?>
                            <img src="<?= base_url('uploads/products/' . $p['gambar']) ?>" class="portfolio-img" alt="<?= esc($p['nama_produk']) ?>">
                        <?php else: ?>
                            <div class="portfolio-img d-flex align-items-center justify-content-center text-muted">
                                <div class="text-center">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                    <p class="small m-0">No Photo</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="card-body text-center">
                            <div class="text-uppercase small text-muted fw-bold mb-1"><?= esc($p['kategori']) ?></div>
                            <h5 class="card-title fw-bold mb-2"><?= esc($p['nama_produk']) ?></h5>

                            <p class="card-text text-muted small mb-3">
                                <?= !empty($p['deskripsi']) ? esc($p['deskripsi']) : 'Bahan berkualitas dengan jahitan rapi.' ?>
                            </p>

                            <div class="mb-3">
                                <span class="price-tag">Estimasi Jahit:</span><br>
                                <span class="price-value">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                            </div>

                            <?php
                            // Link WA dengan pesan spesifik untuk custom
                            $phone = "6285762436530"; // Ganti Nomor HP
                            $text = "Halo Silvy Konveksi, saya tertarik untuk jahit baju dengan model *" . $p['nama_produk'] . "*. Apakah bisa konsultasi?";
                            $waLink = "https://wa.me/$phone?text=" . urlencode($text);
                            ?>
                            <a href="<?= $waLink ?>" target="_blank" class="btn btn-outline-danger rounded-pill w-100 fw-bold">
                                <i class="bi bi-whatsapp"></i> Konsultasi Model Ini
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-collection display-1 d-block mb-3 opacity-25"></i>
                <p>Belum ada referensi jahitan saat ini.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Simple JS untuk Filter Kategori -->
<script>
    function filterKatalog(kategori) {
        const items = document.querySelectorAll('.item-katalog');
        const buttons = document.querySelectorAll('.filter-btn');

        // Reset tombol active
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        items.forEach(item => {
            if (kategori === 'all' || item.getAttribute('data-kategori') === kategori) {
                item.style.display = 'block'; // Tampilkan
                // Tambah animasi fade in simpel
                item.style.opacity = '0';
                setTimeout(() => item.style.opacity = '1', 50);
            } else {
                item.style.display = 'none'; // Sembunyikan
            }
        });
    }
</script>

<?= $this->endSection() ?>