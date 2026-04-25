<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    /* Tombol & Card */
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
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Distribusi Bahan (Produksi)</h4>
        <p class="text-muted small mb-0">Catat pengiriman bahan baku ke penjahit.</p>
    </div>
    <button type="button" class="btn btn-pink-solid" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-send-plus-fill me-2"></i> Kirim Bahan
    </button>
</div>

<!-- DAFTAR PENGIRIMAN (GROUPED) -->
<div class="d-flex flex-column gap-4">

    <?php if (!empty($distribusi)): ?>
        <?php foreach ($distribusi as $group): ?>

            <!-- SATU KOTAK PENGIRIMAN (BATCH) -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <!-- HEADER KOTAK -->
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center"
                    style="border-left: 5px solid #ff4d88;">

                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                            style="width: 45px; height: 45px; background: #ffe6f0; color: #ff4d88;">
                            <?= strtoupper(substr($group['nama_penjahit'], 0, 1)) ?>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-bold text-dark"><?= esc($group['nama_penjahit']) ?></h6>
                            <small class="text-muted">
                                <i class="bi bi-calendar-event me-1"></i>
                                <?= date('d M Y • H:i', strtotime($group['tgl_kirim'])) ?> WIB
                            </small>
                        </div>
                    </div>

                    <div>
                        <?php
                        $isAllDone = true;
                        foreach ($group['items'] as $item) {
                            if ($item['status'] == 'Proses') {
                                $isAllDone = false;
                                break;
                            }
                        }
                        ?>
                        <?php if ($isAllDone): ?>
                            <span class="badge bg-success rounded-pill px-3"><i class="bi bi-check-all"></i> Selesai Semua</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3"><i class="bi bi-clock-history"></i> Dalam Pengerjaan</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- BODY KOTAK -->
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small text-uppercase">
                                <th class="ps-4">Nama Bahan</th>
                                <th>Jumlah</th>
                                <th>Status Item</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($group['items'] as $d): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">
                                        <i class="bi bi-box-seam me-2 text-pink"></i>
                                        <?= esc($d['nama_bahan']) ?>
                                    </td>
                                    <td>
                                        <!-- Pastikan key 'satuan' ada di query model -->
                                        <?= esc($d['jumlah']) ?> <span class="text-muted small"><?= isset($d['satuan']) ? esc($d['satuan']) : '' ?></span>
                                    </td>
                                    <td>
                                        <?php if ($d['status'] == 'Proses'): ?>
                                            <span class="badge bg-light text-warning border border-warning">Proses</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-success border border-success">Diterima</span>
                                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                                <?= date('d/m H:i', strtotime($d['tgl_terima'])) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if ($d['status'] == 'Proses'): ?>
                                            <form action="/admin/distribusi/selesai/<?= $d['id'] ?>" method="post" class="d-inline form-selesai">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3" title="Tandai Selesai">
                                                    <i class="bi bi-check-lg"></i> Terima
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <a href="/admin/distribusi/delete/<?= $d['id'] ?>"
                                            class="btn btn-sm btn-link text-danger btn-delete-confirm p-0 ms-2"
                                            data-name="<?= esc($d['nama_bahan']) ?>"
                                            title="Batalkan Item Ini">
                                            <i class="bi bi-x-circle fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center py-5 text-muted opacity-50">
            <i class="bi bi-box2 display-1 d-block mb-3"></i>
            <p>Belum ada riwayat distribusi bahan.</p>
        </div>
    <?php endif; ?>

</div>

<!-- MODAL KIRIM BAHAN (MULTI ITEM) -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Kirim Bahan ke Penjahit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/admin/distribusi/store" method="post">

                    <div class="mb-4">
                        <label class="small text-muted fw-bold">Pilih Penjahit</label>
                        <select name="id_penjahit" class="form-select bg-light" required>
                            <option value="">-- Pilih Penjahit --</option>
                            <?php foreach ($penjahit as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nama_penjahit'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <label class="small text-muted fw-bold mb-2">Daftar Bahan yang Dikirim</label>
                    <div id="item-container">
                        <div class="row g-2 mb-2 item-row">
                            <div class="col-md-7">
                                <select name="id_bahan[]" class="form-select" required>
                                    <option value="">-- Pilih Bahan --</option>
                                    <?php foreach ($bahan as $b): ?>
                                        <option value="<?= $b['id'] ?>">
                                            <?= $b['nama_bahan'] ?> (Sisa: <?= $b['stok'] ?> <?= $b['satuan'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="jumlah[]" class="form-control" placeholder="Jml" required min="1">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 disabled remove-row">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2 mb-4" onclick="addItem()">
                        <i class="bi bi-plus-circle"></i> Tambah Bahan Lain
                    </button>

                    <button type="submit" class="btn btn-pink-solid w-100 py-2">Kirim Semua</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT JS -->
<script>
    function addItem() {
        const container = document.getElementById('item-container');
        const newRow = document.createElement('div');
        newRow.classList.add('row', 'g-2', 'mb-2', 'item-row');

        newRow.innerHTML = `
            <div class="col-md-7">
                <select name="id_bahan[]" class="form-select" required>
                    <option value="">-- Pilih Bahan --</option>
                    <?php foreach ($bahan as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= $b['nama_bahan'] ?> (Sisa: <?= $b['stok'] ?> <?= $b['satuan'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="jumlah[]" class="form-control" placeholder="Jml" required min="1">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100" onclick="removeItem(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
    }

    function removeItem(button) {
        button.closest('.item-row').remove();
    }

    // SweetAlert Konfirmasi Selesai
    const formsSelesai = document.querySelectorAll('.form-selesai');
    formsSelesai.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Barang Sudah Diterima?',
                text: "Pastikan hasil jahitan sudah kembali ke gudang.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Terima!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>