<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="auth-card">
    <h3 class="brand-title">Daftar Akun</h3>
    <p class="brand-subtitle">Buat akun pelanggan baru</p>

    <form action="/auth/register" method="post">
        <div class="mb-3">
            <label class="form-label small text-muted fw-bold">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label small text-muted fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label small text-muted fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-pink mb-3">Daftar</button>

        <div class="text-center small text-muted">
            Sudah punya akun? <a href="/login" class="link-text">Login disini</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>