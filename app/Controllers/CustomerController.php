<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\KatalogModel;

class CustomerController extends BaseController
{
    // 1. Halaman Katalog Utama
    public function index()
    {
        $model = new KatalogModel();

        $data = [
            'katalog' => $model->findAll(),
            'user_name' => session()->get('name')
        ];

        return view('customer/index', $data);
    }

    // 2. Halaman Form Custom (Perbaikan Syntax Error)
    public function custom()
    {
        $data = ['user_name' => session()->get('name')];
        return view('customer/custom_order', $data);
    }

    // 3. Proses Order Custom (Jahit Sendiri)
    public function processCustom()
    {
        $pesananModel = new PesananModel();

        // --- PERBAIKAN DI SINI (Sama seperti processOrder) ---
        $namaPemesan = $this->request->getVar('nama_pemesan');

        // Jika kosong (user tidak isi form), ambil dari session login
        if (empty($namaPemesan)) {
            $namaPemesan = session()->get('name');
        }
        // -----------------------------------------------------

        $noHp         = $this->request->getVar('no_hp');
        $jenisPakaian = $this->request->getVar('jenis_pakaian');
        $opsiKain     = $this->request->getVar('opsi_kain');
        $jumlah       = $this->request->getVar('jumlah');
        $catatan      = $this->request->getVar('catatan');
        $deadline     = $this->request->getVar('deadline');

        $namaBarang = "$jenisPakaian ($opsiKain)";

        $dataPesanan = [
            'id_user'       => session()->get('id'),
            'nama_pemesan'  => $namaPemesan, // Sekarang pasti terisi
            'no_hp'         => $noHp,
            'jenis_pesanan' => 'Custom',
            'id_produk'     => null,
            'nama_custom'   => $namaBarang,
            'jumlah'        => $jumlah,
            'harga_satuan'  => 0,
            'total_harga'   => 0,
            'status'        => 'Pending',
            'tanggal'       => date('Y-m-d H:i:s')
        ];

        $pesananModel->save($dataPesanan);

        // ... (lanjutan kode sama seperti sebelumnya)
        $idPesanan = $pesananModel->getInsertID();

        $nomorAdmin = "6285712345678"; // Ganti nomor Admin
        $isiPesan   = "Halo Admin, saya ($namaPemesan) mau *Jahit Custom* (ID #$idPesanan).\n";
        $isiPesan  .= "📞 No HP: $noHp\n";
        $isiPesan  .= "--------------------------------\n";
        $isiPesan  .= "👕 Jenis: $jenisPakaian\n";
        $isiPesan  .= "🔢 Jumlah: $jumlah pcs\n";
        $isiPesan  .= "📝 Catatan: $catatan\n";
        $isiPesan  .= "--------------------------------\n";
        $isiPesan  .= "Mohon info estimasi harga.";

        $waLink = "https://wa.me/$nomorAdmin?text=" . urlencode($isiPesan);

        $data = [
            'id_pesanan' => $idPesanan,
            'wa_link'    => $waLink,
            'nama_item'  => $namaBarang,
            'is_custom'  => true
        ];

        return view('customer/order_success', $data);
    }

    // 4. Proses Order Katalog (Dari Tombol Pesan Model)
    public function processOrder()
    {
        $pesananModel = new PesananModel();
        $katalogModel = new KatalogModel();

        // Ambil Data
        $idProduk    = $this->request->getVar('id_produk');
        $jumlah      = $this->request->getVar('jumlah');
        $catatan     = $this->request->getVar('catatan');

        // AMBIL NAMA & HP DARI FORM
        $namaPemesan = $this->request->getVar('nama_pemesan');
        if (empty($namaPemesan)) {
            $namaPemesan = session()->get('name'); // Ambil dari session jika kosong
        }
        // -----------------------------------------------------

        $noHp        = $this->request->getVar('no_hp');

        $produk = $katalogModel->find($idProduk);
        $totalEstimasi = $produk['harga'] * $jumlah;

        $dataPesanan = [
            'id_user'       => session()->get('id'),
            'nama_pemesan'  => $namaPemesan, // Sekarang pasti terisi
            'no_hp'         => $noHp,
            'jenis_pesanan' => 'Katalog',
            'id_produk'     => $idProduk,
            'nama_custom'   => null,
            'jumlah'        => $jumlah,
            'harga_satuan'  => $produk['harga'],
            'total_harga'   => $totalEstimasi,
            'status'        => 'Pending',
            'tanggal'       => date('Y-m-d H:i:s')
        ];

        $pesananModel->save($dataPesanan);
        $idPesanan = $pesananModel->getInsertID();

        // Siapkan Link WA
        $nomorAdmin = "6285762436530"; // Ganti nomor Admin
        $isiPesan   = "Halo Admin, saya ($namaPemesan) sudah buat pesanan di web.\n";
        $isiPesan  .= "🆔 *ID Pesanan: #$idPesanan*\n";
        $isiPesan  .= "📞 No HP: $noHp\n"; // Sertakan No HP di chat
        $isiPesan  .= "👗 Model: " . $produk['nama_produk'] . "\n";
        $isiPesan  .= "📝 Catatan: $catatan\n";
        $isiPesan  .= "Mohon info selanjutnya.";

        $waLink = "https://wa.me/$nomorAdmin?text=" . urlencode($isiPesan);

        $data = [
            'id_pesanan' => $idPesanan,
            'wa_link'    => $waLink,
            'produk'     => $produk,
            'user_name'  => $namaPemesan
        ];

        return view('customer/order_success', $data);
    }
}
