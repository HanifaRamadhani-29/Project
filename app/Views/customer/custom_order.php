<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<style>
    /* CSS Sama seperti sebelumnya */
    .custom-header {
        background: linear-gradient(135deg, #ff9a9e 0%, #ff4d88 100%);
        padding: 3rem 1.5rem;
        border-radius: 0 0 40px 40px;
        color: white;
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 2rem;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        border: 1px solid #ffe6f0;
    }

    .btn-wa-submit {
        background-color: #25D366;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 15px;
        width: 100%;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s;
    }

    .btn-wa-submit:hover {
        background-color: #128C7E;
        transform: translateY(-2px);
    }
</style>

<!-- HEADER -->
<div class="custom-header">
    <h2 class="fw-bold mb-1">Formulir Jahit Custom</h2>
    <p class="opacity-90">Isi detail pesananmu, data akan tercatat di sistem kami.</p>
</div>

<div class="container pb-5" style="max-width: 800px;">

    <div class="form-card">
        <!-- ACTION Mengarah ke Controller ProcessCustom -->
        <form action="/customer/custom/process" method="post">

            <div class="row g-4">
                <!-- Jenis Pakaian -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Mau Jahit Apa?</label>
                    <select name="jenis_pakaian" class="form-select" required>
                        <option value="" selected disabled>Pilih Jenis Pakaian...</option>
                        <option value="Gamis / Dress">Gamis / Dress</option>
                        <option value="Kemeja / Blouse">Kemeja / Blouse</option>
                        <option value="Seragam (Borongan)">Seragam (Borongan)</option>
                        <option value="Rok / Celana">Rok / Celana</option>
                        <option value="Permak / Perbaikan">Permak / Perbaikan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- Opsi Bahan -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Kain / Bahan Baku</label>
                    <select name="opsi_kain" class="form-select" required>
                        <option value="" selected disabled>Pilih Opsi Kain...</option>
                        <option value="Saya Bawa Kain Sendiri">Saya Bawa Kain Sendiri</option>
                        <option value="Beli di Silvy Konveksi">Beli di Silvy Konveksi</option>
                        <option value="Konsultasi Dulu">Mau Konsultasi Dulu</option>
                    </select>
                </div>

                <!-- Estimasi Jumlah -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Perkiraan Jumlah (Pcs)</label>
                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                </div>

                <!-- Tenggat Waktu -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Dibutuhkan Tanggal</label>
                    <input type="date" name="deadline" class="form-control">
                </div>

                <!-- Detail / Deskripsi -->
                <div class="col-12">
                    <label class="form-label fw-bold">Deskripsi Model / Catatan Tambahan</label>
                    <textarea name="catatan" class="form-control" rows="4" placeholder="Contoh: Saya ingin model gamis A-Line, ada rempel di bawah, kerah shanghai. Ukuran badan saya L." required></textarea>
                </div>
            </div>

            <hr class="my-4 opacity-10">

            <button type="submit" class="btn-wa-submit">
                <i class="bi bi-save me-2"></i> Simpan & Lanjut WA
            </button>
            <p class="text-center text-muted small mt-2">
                *Data pesanan akan disimpan, lalu WhatsApp akan terbuka otomatis.
            </p>

        </form>
    </div>

</div>

<?= $this->endSection() ?>