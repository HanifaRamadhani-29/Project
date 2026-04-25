<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Style Tombol Pink */
    .btn-pink-solid {
        background-color: #ff4d88;
        color: white;
        border-radius: 50px;
        padding: 10px 25px;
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

    .card-custom {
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
    }

    .table td {
        vertical-align: middle;
        color: #555;
    }

    /* Avatar Inisial */
    .avatar-circle {
        width: 40px;
        height: 40px;
        background-color: #ffe6f0;
        color: #ff4d88;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
    }
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Daftar Penjahit</h4>
        <p class="text-muted small mb-0">Mitra produksi Silvy Konveksi.</p>
    </div>
    <button type="button" class="btn btn-pink-solid" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-person-plus-fill me-2"></i> Tambah Penjahit
    </button>
</div>

<!-- TABEL DATA -->
<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3" width="50">No</th>
                        <th>Nama Penjahit</th>
                        <th>No. Handphone</th>
                        <th>Alamat</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($penjahit) && is_array($penjahit)): ?>
                        <?php foreach ($penjahit as $key => $p): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $key + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <!-- Inisial Nama -->
                                        <div class="avatar-circle me-3">
                                            <?= strtoupper(substr($p['nama_penjahit'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= esc($p['nama_penjahit']) ?></div>
                                            <small class="text-muted">Mitra Aktif</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', $p['no_hp']) ?>" target="_blank" class="text-decoration-none text-dark fw-bold">
                                        <i class="bi bi-whatsapp text-success me-1"></i> <?= esc($p['no_hp']) ?>
                                    </a>
                                </td>
                                <td class="text-muted small"><?= esc($p['alamat']) ?></td>
                                <td class="text-end pe-4">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                        class="btn btn-sm btn-light border me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit"
                                        data-id="<?= $p['id'] ?>"
                                        data-nama="<?= esc($p['nama_penjahit']) ?>"
                                        data-hp="<?= esc($p['no_hp']) ?>"
                                        data-alamat="<?= esc($p['alamat']) ?>">
                                        <i class="bi bi-pencil text-secondary"></i>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <a href="/admin/penjahit/delete/<?= $p['id'] ?>"
                                        class="btn btn-sm btn-light border text-danger btn-delete-confirm"
                                        data-name="<?= esc($p['nama_penjahit']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-people display-4 d-block mb-3 opacity-25"></i>
                                Belum ada data penjahit.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Penjahit Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/penjahit/store" method="post">
                    <div class="mb-3">
                        <label class="small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_penjahit" class="form-control" required placeholder="Nama Penjahit">
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted">No. Handphone (WA)</label>
                        <input type="text" name="no_hp" class="form-control" required placeholder="08...">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Alamat Domisili</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat Lengkap"></textarea>
                    </div>
                    <button type="submit" class="btn btn-pink-solid w-100 py-2">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Data Penjahit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/penjahit/update" method="post">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_penjahit" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted">No. Handphone</label>
                        <input type="text" name="no_hp" id="edit_hp" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Alamat</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-pink-solid w-100 py-2">Update Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT JS -->
<script>
    const editModal = document.getElementById('modalEdit')
    editModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget

        // Ambil data
        const id = button.getAttribute('data-id')
        const nama = button.getAttribute('data-nama')
        const hp = button.getAttribute('data-hp')
        const alamat = button.getAttribute('data-alamat')

        // Isi form
        editModal.querySelector('#edit_id').value = id
        editModal.querySelector('#edit_nama').value = nama
        editModal.querySelector('#edit_hp').value = hp
        editModal.querySelector('#edit_alamat').value = alamat
    })
</script>

<?= $this->endSection() ?>