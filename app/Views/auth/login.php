<!-- GANTI extend('layouts/app') MENJADI extend('layouts/auth') -->
<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="auth-card">
    <div class="text-center mb-4">
        <i class="bi bi-scissors fs-1 text-pink" style="color: #ff4d88;"></i>
    </div>
    <h3 class="brand-title">Silvy Konveksi</h3>

    <!-- Alert Error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center small py-2 rounded-3">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success text-center small py-2 rounded-3">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="/auth/process" method="post">
        <div class="mb-3">
            <label class="form-label small text-muted fw-bold">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-3 ps-3 text-muted"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control border-start-0 rounded-end-3" placeholder="alamat email" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small text-muted fw-bold">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-3 ps-3 text-muted"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control border-start-0 rounded-end-3" placeholder="password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-pink mb-3">
            Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
        </button>

        <div class="text-center small text-muted">
            Belum punya akun? <a href="/register" class="link-text">Daftar Pelanggan</a>
        </div>

        <div class="text-center mt-3 small">
            <a href="/" class="text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>