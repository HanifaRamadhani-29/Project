<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    .btn-add-order {
        background-color: #ff4d88;
        color: white;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        border: none;
        box-shadow: 0 4px 10px rgba(255, 77, 136, 0.3);
        transition: all 0.3s;
    }

    .btn-add-order:hover {
        background-color: #d63384;
        color: white;
        transform: translateY(-2px);
    }

    .table-card {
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

    /* Badge Status */
    .badge-Pending {
        background: #fff3cd;
        color: #856404;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 0.8rem;
    }

    .badge-Lunas {
        background: #d1e7dd;
        color: #0f5132;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 0.8rem;
    }

    .badge-Dikirim {
        background: #cff4fc;
        color: #055160;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 0.8rem;
    }

    .badge-Selesai {
        background: #ff4d88;
        color: white;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 0.8rem;
    }
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Catatan Pesanan</h4>
        <p class="text-muted small mb-0">Logbook pesanan & hitung total harga.</p>
    </div>
    <button type="button" class="btn btn-add-order" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-calculator"></i> Catat Pesanan
    </button>
</div>

<!-- Tabel Pesanan -->
<div class="card table-card bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">No</th>
                        <th>Tanggal</th>
                        <th>Pemesan</th>
                        <th>Rincian Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pesanan) && is_array($pesanan)): ?>
                        <?php foreach ($pesanan as $key => $p): ?>
                            <tr>
                                <td class="ps-4"><?= $key + 1 ?></td>
                                <td class="text-muted small"><?= date('d/m/y', strtotime($p['tanggal'])) ?></td>

                                <td>
                                    <div class="fw-bold text-dark">
                                        <?= !empty($p['nama_pemesan']) ? esc($p['nama_pemesan']) : 'Tanpa Nama' ?>
                                    </div>
                                    <div class="mb-1">
                                        <?php if (!empty($p['id_user'])): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill" style="font-size: 0.6rem;">
                                                <i class="bi bi-person-check-fill"></i> Member
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill" style="font-size: 0.6rem;">
                                                <i class="bi bi-person"></i> Manual
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-whatsapp text-success"></i> <?= esc($p['no_hp']) ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-bold text-secondary"><?= esc($p['nama_custom']) ?></div>
                                    <div class="small text-muted">
                                        <?= esc($p['jumlah']) ?> pcs x Rp <?= number_format($p['harga_satuan'], 0, ',', '.') ?>
                                    </div>
                                </td>

                                <td class="text-pink fw-bold">
                                    Rp <?= number_format($p['total_harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <span class="badge-<?= $p['status'] ?>">
                                        <?= $p['status'] ?>
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <!-- TOMBOL EDIT STATUS -->
                                    <!-- Perhatikan data-bs-target harus #modalStatus -->
                                    <button type="button" class="btn btn-sm btn-light border me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalStatus"
                                        data-id="<?= $p['id'] ?>"
                                        data-status="<?= $p['status'] ?>"
                                        title="Ubah Status">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>

                                    <!-- TOMBOL HAPUS -->
                                    <a href="/admin/pesanan/delete/<?= $p['id'] ?>"
                                        class="btn btn-sm btn-light border text-danger btn-delete-confirm"
                                        data-name="<?= esc($p['nama_pemesan']) ?>"
                                        title="Hapus Pesanan">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada catatan pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL CATAT PESANAN (INPUT FORM) -->
<!-- ============================================= -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Catat & Hitung Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/pesanan/store" method="post">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Nama Pelanggan</label>
                            <input type="text" name="nama_pemesan" class="form-control" required placeholder="Nama">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">No HP (Opsional)</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08...">
                        </div>
                    </div>
                    <hr class="my-3 opacity-10">
                    <div class="mb-3">
                        <label class="small text-muted">Nama Barang / Jasa</label>
                        <input type="text" name="nama_custom" class="form-control" required placeholder="Cth: Jahit Seragam PKK">
                    </div>
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label class="small text-muted">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_satuan" class="form-control" required placeholder="0">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Jumlah (Pcs)</label>
                            <input type="number" name="jumlah" class="form-control" value="1" required min="1">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-add-order w-100 py-2">Simpan & Hitung Total</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL UPDATE STATUS (ID="modalStatus") -->
<!-- ============================================= -->
<div class="modal fade" id="modalStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold">Update Status Pesanan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/pesanan/update" method="post">
                    <!-- ID Disimpan di sini -->
                    <input type="hidden" name="id" id="status_id">

                    <div class="mb-3">
                        <label class="small text-muted mb-2">Pilih Status Baru:</label>
                        <select name="status" id="status_val" class="form-select">
                            <option value="Pending">Pending</option>
                            <option value="Lunas">Lunas</option>
                            <option value="Dikirim">Dikirim</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-sm">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- SCRIPT JS (WAJIB ADA DI BAWAH) -->
<!-- ============================================= -->
<script>
    const statusModal = document.getElementById('modalStatus')
    if (statusModal) {
        statusModal.addEventListener('show.bs.modal', event => {
            // Tombol yang diklik
            const button = event.relatedTarget

            // Ambil data dari tombol
            const id = button.getAttribute('data-id')
            const status = button.getAttribute('data-status')

            // Masukkan ke input dalam modal
            statusModal.querySelector('#status_id').value = id
            statusModal.querySelector('#status_val').value = status
        })
    }
</script>

<?= $this->endSection() ?>