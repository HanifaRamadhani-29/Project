<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Tombol & Card Style */
    .btn-pink-solid {
        background-color: #ff4d88;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        font-weight: 600;
        border: none;
        box-shadow: 0 4px 10px rgba(255, 77, 136, 0.3);
        transition: all 0.3s;
    }

    .btn-pink-solid:hover {
        background-color: #d63384;
        color: white;
        transform: translateY(-2px);
    }

    .card-stok {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .table th {
        background-color: #fff0f6;
        color: #d63384;
        font-weight: 600;
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    .table td {
        vertical-align: middle;
        color: #555;
    }

    /* Indikator Stok */
    .badge-aman {
        background-color: #d1e7dd;
        color: #0f5132;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
    }

    .badge-menipis {
        background-color: #fff3cd;
        color: #856404;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
    }

    .badge-habis {
        background-color: #f8d7da;
        color: #842029;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
    }
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Kelola Stok Bahan</h4>
        <p class="text-muted small mb-0">Monitor ketersediaan kain dan perlengkapan jahit.</p>
    </div>
    <button type="button" class="btn btn-pink-solid" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Bahan
    </button>
</div>

<!-- TABEL DATA -->
<div class="card card-stok bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">No</th>
                        <th>Nama Bahan</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bahan) && is_array($bahan)): ?>
                        <?php foreach ($bahan as $key => $m): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $key + 1 ?></td>
                                <td class="fw-bold text-dark"><?= esc($m['nama_bahan']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($m['jenis']) ?></span></td>
                                <td>
                                    <!-- Logika Warna Stok -->
                                    <?php if ($m['stok'] <= 0): ?>
                                        <span class="badge-habis">Habis (0)</span>
                                    <?php elseif ($m['stok'] <= 10): ?>
                                        <span class="badge-menipis">Menipis: <?= $m['stok'] ?></span>
                                    <?php else: ?>
                                        <span class="badge-aman"><?= $m['stok'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= esc($m['satuan']) ?></td>
                                <td class="text-end pe-4">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                        class="btn btn-sm btn-light border me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $m['id'] ?>"
                                        data-nama="<?= esc($m['nama_bahan']) ?>"
                                        data-jenis="<?= esc($m['jenis']) ?>"
                                        data-stok="<?= $m['stok'] ?>"
                                        data-satuan="<?= esc($m['satuan']) ?>">
                                        <i class="bi bi-pencil text-secondary"></i>
                                    </button>

                                    <!-- Tombol Hapus (SweetAlert) -->
                                    <a href="/admin/bahan/delete/<?= $m['id'] ?>"
                                        class="btn btn-sm btn-light border text-danger btn-delete-confirm"
                                        data-name="<?= esc($m['nama_bahan']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted opacity-50">
                                <i class="bi bi-box-seam display-4 d-block mb-2"></i>
                                Belum ada data bahan baku.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- MODAL TAMBAH BAHAN -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Bahan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/bahan/store" method="post">
                    <div class="mb-3">
                        <label class="small text-muted">Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" placeholder="Cth: Kain Katun Jepang" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="Kain">Kain</option>
                                <option value="Benang">Benang</option>
                                <option value="Kancing">Kancing</option>
                                <option value="Resleting">Resleting</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Satuan</label>
                            <select name="satuan" class="form-select">
                                <option value="Meter">Meter</option>
                                <option value="Yard">Yard</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Roll">Roll</option>
                                <option value="Kg">Kg</option>
                                <option value="Lusin">Lusin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" required>
                    </div>
                    <button type="submit" class="btn btn-pink-solid w-100 py-2">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT BAHAN -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Data Bahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/bahan/update" method="post">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="small text-muted">Nama Bahan</label>
                        <input type="text" name="nama_bahan" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Jenis</label>
                            <select name="jenis" id="edit_jenis" class="form-select">
                                <option value="Kain">Kain</option>
                                <option value="Benang">Benang</option>
                                <option value="Kancing">Kancing</option>
                                <option value="Resleting">Resleting</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Satuan</label>
                            <select name="satuan" id="edit_satuan" class="form-select">
                                <option value="Meter">Meter</option>
                                <option value="Yard">Yard</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Roll">Roll</option>
                                <option value="Kg">Kg</option>
                                <option value="Lusin">Lusin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Update Stok</label>
                        <input type="number" name="stok" id="edit_stok" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-pink-solid w-100 py-2">Update Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT JS UNTUK MODAL EDIT -->
<script>
    const editModal = document.getElementById('modalEdit')
    editModal.addEventListener('show.bs.modal', event => {
        // 1. Tangkap tombol yang diklik
        const button = event.relatedTarget

        // 2. Ambil data dari atribut tombol (data-*)
        const id = button.getAttribute('data-id')
        const nama = button.getAttribute('data-nama')
        const jenis = button.getAttribute('data-jenis')
        const stok = button.getAttribute('data-stok')
        const satuan = button.getAttribute('data-satuan')

        // 3. Masukkan data ke dalam input form modal
        editModal.querySelector('#edit_id').value = id
        editModal.querySelector('#edit_nama').value = nama
        editModal.querySelector('#edit_jenis').value = jenis
        editModal.querySelector('#edit_stok').value = stok
        editModal.querySelector('#edit_satuan').value = satuan
    })
</script>

<?= $this->endSection() ?>