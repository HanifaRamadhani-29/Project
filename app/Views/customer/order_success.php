<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">

            <div class="card border-0 shadow-lg rounded-4 p-4">
                <div class="card-body">
                    <div class="mb-4 text-success">
                        <i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i>
                    </div>

                    <h3 class="fw-bold text-dark">Pesanan Berhasil Dibuat!</h3>
                    <p class="text-muted">
                        Data pesanan Anda sudah tercatat di sistem kami dengan <br>
                        <strong>ID Pesanan: #<?= $id_pesanan ?></strong>
                    </p>

                    <div class="alert alert-light border my-4 text-start">
                        <small class="text-muted text-uppercase fw-bold">Detail:</small>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="fw-bold">
                                <?php
                                // Logika Tampilan: Jika Custom pakai $nama_item, jika Katalog pakai $produk
                                if (isset($is_custom) && $is_custom) {
                                    echo esc($nama_item);
                                } else {
                                    echo esc($produk['nama_produk']);
                                }
                                ?>
                            </span>
                            <span class="badge bg-warning text-dark">Menunggu Konsultasi</span>
                        </div>
                    </div>

                    <p class="small text-secondary mb-4">
                        Langkah Terakhir: Hubungi Admin via WhatsApp untuk mengirimkan detail ukuran dan negosiasi harga.
                    </p>

                    <a href="<?= $wa_link ?>" target="_blank" class="btn w-100 text-white fw-bold py-3 shadow-sm"
                        style="background: #25D366; border-radius: 50px;">
                        <i class="bi bi-whatsapp me-2"></i> Chat Admin Sekarang
                    </a>

                    <a href="/customer/area" class="btn btn-link text-muted mt-3 text-decoration-none">
                        Kembali ke Halaman Utama
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>