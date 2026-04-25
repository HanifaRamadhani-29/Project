<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Style tetap sama */
    .btn-add-product {
        background-color: #ff4d88;
        color: white;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        border: none;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(255, 77, 136, 0.3);
    }

    .btn-add-product:hover {
        background-color: #d63384;
        color: white;
        transform: translateY(-2px);
    }

    .product-card {
        border: none;
        border-radius: 16px;
        background: white;
        transition: transform 0.2s;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .product-img-wrapper {
        height: 220px;
        background-color: #ffe6f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-title {
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }

    .product-desc {
        color: #888;
        font-size: 0.85rem;
        margin-bottom: 15px;
        display: -webkit-box;
        /* -webkit-line-clamp: 2; */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        color: #ff4d88;
        font-weight: 700;
        font-size: 1rem;
    }

    .btn-action {
        border-radius: 8px;
        padding: 8px 0;
        font-size: 0.9rem;
        font-weight: 500;
        width: 48%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-edit {
        border: 1px solid #ddd;
        color: #555;
        background: white;
    }

    .btn-edit:hover {
        background: #f8f9fa;
        border-color: #ccc;
        color: #333;
    }

    .btn-delete {
        border: 1px solid #ffcccc;
        color: #ff4d88;
        background: white;
    }

    .btn-delete:hover {
        background: #fff0f5;
        border-color: #ff4d88;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Kelola Katalog (Model & Harga Jasa)</h4>
    <button type="button" class="btn btn-add-product" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Model
    </button>
</div>

<div class="row g-4">
    <?php if (!empty($katalog) && is_array($katalog)): ?>
        <?php foreach ($katalog as $p): ?>
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <?php if (!empty($p['gambar'])): ?>
                            <img src="<?= base_url('uploads/products/' . $p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>">
                        <?php else: ?>
                            <div class="text-center text-muted opacity-25"><i class="bi bi-image" style="font-size: 3rem;"></i></div>
                        <?php endif; ?>
                    </div>

                    <div class="p-3">
                        <div class="product-title"><?= esc($p['nama_produk']) ?></div>
                        <div class="product-desc"><?= !empty($p['deskripsi']) ? esc($p['deskripsi']) : esc($p['kategori']) ?></div>

                        <div class="mb-3 d-flex justify-content-between align-items-end">
                            <span class="badge bg-light text-secondary border"><?= esc($p['kategori']) ?></span>
                            <!-- TAMPILKAN HARGA JASA -->
                            <div class="text-end">
                                <small class="text-muted d-block" style="font-size: 0.65rem;">HARGA JASA</small>
                                <span class="product-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <hr class="opacity-25 my-3">

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-action btn-edit"
                                data-bs-toggle="modal" data-bs-target="#modalEdit"
                                data-id="<?= $p['id'] ?>"
                                data-nama="<?= esc($p['nama_produk']) ?>"
                                data-kategori="<?= esc($p['kategori']) ?>"
                                data-harga="<?= $p['harga'] ?>"
                                data-deskripsi="<?= esc($p['deskripsi']) ?>">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>

                            <a href="/admin/katalog/delete/<?= $p['id'] ?>"
                                class="btn btn-action btn-delete btn-delete-confirm"
                                data-name="<?= esc($p['nama_produk']) ?>">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5 text-muted">Belum ada model katalog.</div>
    <?php endif; ?>
</div>

<!-- MODAL TAMBAH (ADA HARGA) -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Model Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/katalog/store" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small text-muted">Nama Model</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Kategori</label>
                            <input type="text" name="kategori" class="form-control" placeholder="Gamis/Kemeja">
                        </div>
                        <div class="col-6">
                            <!-- INPUT HARGA KEMBALI ADA -->
                            <label class="small text-muted">Harga Jasa (Rp)</label>
                            <input type="number" name="harga" class="form-control" required placeholder="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Foto Referensi</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-add-product w-100 py-2">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT (ADA HARGA) -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Model</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/katalog/update" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="small text-muted">Nama Model</label>
                        <input type="text" name="nama_produk" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Kategori</label>
                            <input type="text" name="kategori" id="edit_kategori" class="form-control">
                        </div>
                        <div class="col-6">
                            <!-- INPUT HARGA EDIT -->
                            <label class="small text-muted">Harga Jasa (Rp)</label>
                            <input type="number" name="harga" id="edit_harga" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-add-product w-100 py-2">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const editModal = document.getElementById('modalEdit')
    editModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget
        // Ambil data termasuk harga
        editModal.querySelector('#edit_id').value = button.getAttribute('data-id')
        editModal.querySelector('#edit_nama').value = button.getAttribute('data-nama')
        editModal.querySelector('#edit_kategori').value = button.getAttribute('data-kategori')
        editModal.querySelector('#edit_harga').value = button.getAttribute('data-harga')
        editModal.querySelector('#edit_deskripsi').value = button.getAttribute('data-deskripsi')
    })
</script>

<?= $this->endSection() ?>