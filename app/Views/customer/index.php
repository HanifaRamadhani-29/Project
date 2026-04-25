<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<style>
    /* --- CSS MODERN SILVY STYLE --- */

    /* 1. Header Area */
    .member-header {
        background: linear-gradient(135deg, #ff9a9e 0%, #ff4d88 100%);
        padding: 3rem 1.5rem;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    /* Hiasan background abstrak */
    .bg-circle {
        position: absolute;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
    }

    .c1 {
        width: 200px;
        height: 200px;
        top: -50px;
        right: -50px;
    }

    .c2 {
        width: 100px;
        height: 100px;
        bottom: 20px;
        left: 20px;
    }

    /* Search Bar */
    .search-container {
        position: relative;
        max-width: 500px;
        margin: 1.5rem auto 0;
    }

    .search-input {
        width: 100%;
        padding: 15px 25px;
        padding-left: 55px;
        border-radius: 50px;
        border: none;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        font-size: 1rem;
        outline: none;
        transition: all 0.3s;
    }

    .search-input:focus {
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        transform: scale(1.02);
    }

    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #ff4d88;
        font-size: 1.2rem;
    }

    /* 2. Filter Kategori Pills */
    .category-scroll {
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 10px;
        scrollbar-width: none;
    }

    .category-scroll::-webkit-scrollbar {
        display: none;
    }

    .filter-pill {
        display: inline-block;
        padding: 8px 20px;
        margin: 0 5px;
        background: white;
        border: 1px solid #ffe6f0;
        color: #666;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .filter-pill:hover,
    .filter-pill.active {
        background: #ff4d88;
        color: white;
        border-color: #ff4d88;
        box-shadow: 0 5px 15px rgba(255, 77, 136, 0.3);
    }

    /* 3. Card Produk */
    .card-pro {
        border: none;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        position: relative;
    }

    .card-pro:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    /* Gambar Zoom Effect */
    .img-frame {
        height: 320px;
        overflow: hidden;
        position: relative;
        background-color: #f8f9fa;
    }

    .img-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card-pro:hover .img-frame img {
        transform: scale(1.1);
    }

    /* Badge Custom */
    .badge-float {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #ff4d88;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        z-index: 2;
    }

    .card-body {
        padding: 1.5rem;
    }

    .pro-cat {
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        color: #999;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .pro-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-wa-block {
        display: block;
        width: 100%;
        background: #25D366;
        color: white;
        border: none;
        padding: 10px 0;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-wa-block:hover {
        background: #128C7E;
        color: white;
        box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
    }
</style>

<!-- 1. HEADER & SEARCH -->
<div class="member-header text-center">
    <div class="bg-circle c1"></div>
    <div class="bg-circle c2"></div>

    <div style="position: relative; z-index: 2;">
        <h2 class="fw-bold mb-1">Halo, <?= esc($user_name) ?>! ✨</h2>
        <p class="opacity-75 mb-4">Mau jahit model apa hari ini?</p>

        <!-- Search Bar -->
        <div class="search-container">
            <i class="bi bi-search search-icon"></i>
            <input type="text" id="searchInput" class="search-input" placeholder="Cari model (misal: Gamis, Batik)..." onkeyup="filterItems()">
        </div>
    </div>
</div>

<div class="container pb-5">

    <!-- 2. FILTER KATEGORI -->
    <div class="text-center mb-4">
        <div class="category-scroll" id="categoryContainer">
            <span class="filter-pill active" onclick="filterCategory('all', this)">Semua Model</span>
            <?php
            // Ambil kategori unik
            $kategoriUnik = array_unique(array_column($katalog, 'kategori'));
            foreach ($kategoriUnik as $kat):
                if (!empty($kat)):
            ?>
                    <span class="filter-pill" onclick="filterCategory('<?= esc($kat) ?>', this)">
                        <?= esc($kat) ?>
                    </span>
            <?php endif;
            endforeach; ?>
        </div>
    </div>

    <!-- 3. GRID PRODUK -->
    <div class="row g-4" id="productsGrid">

        <?php if (!empty($katalog)): ?>
            <?php foreach ($katalog as $p): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 product-item"
                    data-name="<?= strtolower(esc($p['nama_produk'])) ?>"
                    data-category="<?= esc($p['kategori']) ?>">

                    <div class="card-pro">
                        <div class="badge-float"><i class="bi bi-scissors"></i> Custom</div>

                        <div class="img-frame">
                            <?php if (!empty($p['gambar'])): ?>
                                <img src="<?= base_url('uploads/products/' . $p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <div class="pro-cat"><?= esc($p['kategori']) ?></div>
                            <h5 class="pro-title" title="<?= esc($p['nama_produk']) ?>"><?= esc($p['nama_produk']) ?></h5>

                            <!-- TOMBOL: Memicu Modal Order -->
                            <button type="button"
                                class="btn-wa-block"
                                data-bs-toggle="modal"
                                data-bs-target="#modalOrder"
                                data-id="<?= $p['id'] ?>"
                                data-nama="<?= esc($p['nama_produk']) ?>"
                                data-harga="<?= $p['harga'] ?>">
                                <i class="bi bi-cart-plus"></i> Pesan Model Ini
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-emoji-frown display-4 d-block mb-3 opacity-25"></i>
                <p>Belum ada referensi model saat ini.</p>
            </div>
        <?php endif; ?>

        <div id="noResult" class="col-12 text-center py-5 d-none">
            <p class="text-muted fs-5">Model yang kamu cari tidak ditemukan 😔</p>
        </div>

    </div>
</div>

<!-- ========================================================= -->
<!-- TAMBAHAN: MODAL ORDER & SCRIPT -->
<!-- ========================================================= -->

<!-- MODAL ORDER SYSTEM -->
<div class="modal fade" id="modalOrder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/customer/order/process" method="post">
                    <input type="hidden" name="id_produk" id="order_id_produk">

                    <div class="alert alert-light border text-center mb-3" style="background-color: #ffe6f0; border-color: #ff4d88;">
                        <strong class="text-pink" style="color: #ff4d88;" id="order_nama_produk">Nama Produk</strong><br>
                        <small class="text-muted">Estimasi Jasa: Rp <span id="order_harga">0</span> / pcs</small>
                    </div>

                    <!-- INPUT NAMA PEMESAN (DITAMBAHKAN) -->
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" value="<?= esc($user_name) ?>" required>
                    </div>

                    <!-- INPUT NO WA (DITAMBAHKAN) -->
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Nomor WhatsApp (Aktif)</label>
                        <input type="number" name="no_hp" class="form-control" placeholder="Contoh: 62812345678" required>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Jumlah (Pcs)</label>
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                    </div>

                    <div class="mb-4">
                        <label class="small text-muted fw-bold">Catatan Ukuran / Permintaan Khusus</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Lengan agak panjang, pakai furing, warna merah maroon..."></textarea>
                        <div class="form-text small">*Detail ukuran akan dibahas lebih lanjut via WhatsApp.</div>
                    </div>

                    <button type="submit" class="btn w-100 text-white fw-bold py-2" style="background: #ff4d88; border-radius: 50px;">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4. JAVASCRIPT UNTUK SEARCH, FILTER, & MODAL -->
<script>
    // Logic Search
    function filterItems() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const items = document.querySelectorAll('.product-item');
        let visibleCount = 0;
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            if (name.includes(input)) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        document.getElementById('noResult').classList.toggle('d-none', visibleCount > 0);
    }

    // Logic Kategori
    function filterCategory(category, element) {
        document.querySelectorAll('.filter-pill').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
        document.getElementById('searchInput').value = '';

        const items = document.querySelectorAll('.product-item');
        let visibleCount = 0;
        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            if (category === 'all' || itemCat === category) {
                item.style.display = 'block';
                item.style.opacity = 0;
                setTimeout(() => item.style.opacity = 1, 50);
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        document.getElementById('noResult').classList.toggle('d-none', visibleCount > 0);
    }

    // Logic Modal Order
    const modalOrder = document.getElementById('modalOrder')
    modalOrder.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget

        const id = button.getAttribute('data-id')
        const nama = button.getAttribute('data-nama')
        const harga = button.getAttribute('data-harga')
        const hargaFormat = new Intl.NumberFormat('id-ID').format(harga);

        modalOrder.querySelector('#order_id_produk').value = id
        modalOrder.querySelector('#order_nama_produk').innerText = nama
        modalOrder.querySelector('#order_harga').innerText = hargaFormat
    })
</script>

<?= $this->endSection() ?>