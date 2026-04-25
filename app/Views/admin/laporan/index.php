<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Pusat Laporan</h4>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 text-center">
                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3">
                    <i class="bi bi-printer text-pink fs-1" style="color: #ff4d88;"></i>
                </div>
                <h5 class="fw-bold">Cetak Laporan Berkala</h5>
                <p class="text-muted small">Pilih jenis laporan dan periode tanggal.</p>
            </div>
            <div class="card-body px-5 pb-5">

                <form action="/admin/laporan/cetak" method="post" target="_blank">

                    <!-- Pilih Jenis -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Jenis Laporan</label>
                        <select name="jenis_laporan" class="form-select" id="pilihLaporan">
                            <option value="pesanan">Laporan Pesanan (Omzet)</option>
                            <option value="stok">Laporan Stok Bahan</option>
                            <option value="distribusi">Laporan Distribusi Penjahit</option>
                        </select>
                    </div>

                    <!-- Pilih Tanggal (Group) -->
                    <div id="areaTanggal">
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Dari Tanggal</label>
                                <input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Sampai Tanggal</label>
                                <input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100 text-white fw-bold py-2" style="background-color: #ff4d88; border-radius: 50px;">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Cetak Sekarang
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- Script: Sembunyikan tanggal jika pilih Stok (karena stok itu realtime) -->
<script>
    const pilih = document.getElementById('pilihLaporan');
    const area = document.getElementById('areaTanggal');

    pilih.addEventListener('change', function() {
        if (this.value === 'stok') {
            area.style.display = 'none';
            // Disable required agar tidak error
            area.querySelectorAll('input').forEach(el => el.removeAttribute('required'));
        } else {
            area.style.display = 'block';
            area.querySelectorAll('input').forEach(el => el.setAttribute('required', ''));
        }
    });
</script>

<?= $this->endSection() ?>