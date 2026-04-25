<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Custom Card Styles untuk Dashboard */
    .card-stat {
        border: none;
        border-radius: 12px;
        color: white;
        padding: 20px;
        height: 140px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
        position: relative;
        overflow: hidden;
    }

    .card-stat:hover {
        transform: translateY(-5px);
    }

    /* Hiasan Background Card */
    .card-stat::after {
        content: "";
        position: absolute;
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        top: -20px;
        right: -20px;
    }

    /* Gradient Pink */
    .bg-gradient-pink {
        background: linear-gradient(135deg, #FFACC7 0%, #ff4d88 100%);
    }

    /* Gradient Purple */
    .bg-gradient-purple {
        background: linear-gradient(135deg, #BE5985 0%, #8e44ad 100%);
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1.2;
    }

    .stat-desc {
        font-size: 0.8rem;
        opacity: 0.8;
    }

    /* Recent Order Card */
    .card-recent {
        background: white;
        border-radius: 12px;
        border: none;
        padding: 25px;
        margin-top: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .recent-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    /* Warna Status Dinamis */
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-Pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-Lunas {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .status-Dikirim {
        background-color: #cff4fc;
        color: #055160;
    }

    .status-Selesai {
        background-color: #ffe6f0;
        color: #d63384;
    }
</style>

<div class="row g-4">
    <!-- Card 1: Total Produk (Pink) -->
    <div class="col-md-6 col-lg-6">
        <div class="card-stat bg-gradient-pink">
            <div class="stat-label">Total Produk</div>
            <div class="stat-value"><?= $total_produk ?></div>
            <div class="stat-desc">Model dalam katalog</div>
        </div>
    </div>

    <!-- Card 2: Pesanan Baru (Ungu) -->
    <div class="col-md-6 col-lg-6">
        <div class="card-stat bg-gradient-purple">
            <div class="stat-label">Pesanan Baru</div>
            <div class="stat-value"><?= $pesanan_baru ?></div>
            <div class="stat-desc">Menunggu proses (Pending)</div>
        </div>
    </div>
</div>

<!-- Section: Pesanan Terbaru -->
<div class="card-recent">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">Pesanan Terbaru</h5>
        <a href="/admin/pesanan" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Lihat Semua</a>
    </div>

    <!-- Cek apakah ada data -->
    <?php if (!empty($pesanan_terbaru)): ?>
        <?php foreach ($pesanan_terbaru as $p): ?>
            <div class="recent-item">
                <div class="d-flex align-items-center gap-3">
                    <!-- Avatar Inisial -->
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                        style="width: 40px; height: 40px; background: #ffb7b2;">
                        <?= strtoupper(substr($p['nama_pemesan'], 0, 1)) ?>
                    </div>

                    <div>
                        <div class="fw-bold text-dark"><?= esc($p['nama_pemesan']) ?></div>
                        <div class="small text-muted">
                            <!-- Logika Tampilan Produk (Katalog vs Custom) -->
                            <?php if ($p['jenis_pesanan'] == 'Katalog'): ?>
                                <i class="bi bi-tag-fill text-pink"></i> <?= esc($p['nama_produk']) ?>
                            <?php else: ?>
                                <i class="bi bi-scissors text-purple"></i> Custom: <?= esc($p['nama_custom']) ?>
                            <?php endif; ?>

                            <span class="ms-1 text-secondary">• <?= esc($p['jumlah']) ?> pcs</span>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <!-- Badge Status dengan class dinamis -->
                    <span class="status-badge status-<?= $p['status'] ?>">
                        <?= $p['status'] ?>
                    </span>
                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                        <?= date('d M • H:i', strtotime($p['tanggal'])) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center py-4 text-muted opacity-50">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Belum ada pesanan masuk.
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>