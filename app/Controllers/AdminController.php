<?php

namespace App\Controllers;

// Pastikan nama file Model sesuai dengan yang ada di folder app/Models
use App\Models\KatalogModel;      // Pastikan file KatalogModel.php ada
use App\Models\PesananModel;      // Pastikan file PesananModel.php ada
use App\Models\BahanModel;        // Pastikan file BahanModel.php ada (atau MaterialModel)
use App\Models\DistribusiModel;   // Pastikan file DistribusiModel.php ada
use App\Models\PenjahitModel;     // Pastikan file PenjahitModel.php ada

class AdminController extends BaseController
{
    // 1. Dashboard
    public function dashboard()
    {
        $katalogModel = new KatalogModel();
        $pesananModel = new PesananModel();

        // 1. Hitung Total Produk Aktif
        $totalProduk = $katalogModel->countAll();

        // 2. Hitung Pesanan Baru (Status 'Pending')
        $pesananBaru = $pesananModel->where('status', 'Pending')->countAllResults();

        // 3. Ambil 5 Pesanan Terakhir (Join dengan Katalog untuk nama produk)
        $pesananTerbaru = $pesananModel->select('pesanan.*, katalog.nama_produk')
            ->join('katalog', 'katalog.id = pesanan.id_produk', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->limit(5) // Cuma ambil 5 baris
            ->findAll();

        $data = [
            'total_produk'    => $totalProduk,
            'pesanan_baru'    => $pesananBaru,
            'pesanan_terbaru' => $pesananTerbaru
        ];

        return view('admin/dashboard', $data);
    }

    // --- KATALOG ---

    // Tampilkan Daftar Katalog

    public function katalog()
    {
        $model = new KatalogModel();

        // Ambil data dari database, urutkan dari yang terbaru
        $data['katalog'] = $model->orderBy('id', 'DESC')->findAll();

        // Tampilkan View
        return view('admin/katalogs/index', $data);
    }
    public function katalogStore()
    {
        $model = new KatalogModel();

        $file = $this->request->getFile('image');
        $imageName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move('uploads/products', $imageName);
        }

        $model->save([
            'nama_produk' => $this->request->getVar('nama_produk'),
            'kategori'    => $this->request->getVar('kategori'),

            // KEMBALIKAN INPUT HARGA
            'harga'       => $this->request->getVar('harga'),

            'deskripsi'   => $this->request->getVar('deskripsi'),
            'gambar'      => $imageName,
            'stok'        => 0 // Stok tetap 0 (karena jasa)
        ]);

        return redirect()->to('/admin/katalog');
    }

    public function katalogUpdate()
    {
        $model = new KatalogModel();
        $id = $this->request->getVar('id');
        $file = $this->request->getFile('image');

        $produkLama = $model->find($id);
        $imageName = $produkLama['gambar'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move('uploads/products', $imageName);
        }

        $model->save([
            'id'          => $id,
            'nama_produk' => $this->request->getVar('nama_produk'),
            'kategori'    => $this->request->getVar('kategori'),

            // KEMBALIKAN INPUT HARGA
            'harga'       => $this->request->getVar('harga'),

            'deskripsi'   => $this->request->getVar('deskripsi'),
            'gambar'      => $imageName
        ]);

        return redirect()->to('/admin/katalog');
    }

    // Hapus Katalog
    public function katalogDelete($id)
    {
        $model = new KatalogModel();
        $model->delete($id);

        // Tambahkan baris ini:
        session()->setFlashdata('sukses', 'Produk berhasil dihapus dari katalog.');

        return redirect()->to('/admin/katalog');
    }

    // ----------------------------------------------------------------
    // 5. KELOLA PESANAN (MANUAL INPUT)
    // ----------------------------------------------------------------

    public function pesanan()
    {
        $pesananModel = new PesananModel();

        // Ambil data pesanan (Tidak perlu join ke katalog lagi)
        $data['pesanan'] = $pesananModel->orderBy('id', 'DESC')->findAll();

        return view('admin/pesanan/index', $data);
    }

    public function pesananStore()
    {
        $pesananModel = new PesananModel();

        // 1. Ambil Data dari Form
        $namaBarang  = $this->request->getVar('nama_custom');
        $jumlah      = $this->request->getVar('jumlah');
        $hargaSatuan = $this->request->getVar('harga_satuan');

        // 2. Hitung Total
        $totalHarga = $hargaSatuan * $jumlah;

        // 3. Simpan ke Database
        $pesananModel->save([
            // PASTIKAN BARIS INI ADA:
            'nama_pemesan'  => $this->request->getVar('nama_pemesan'),

            'no_hp'         => $this->request->getVar('no_hp'),
            'jenis_pesanan' => 'Custom',
            'id_produk'     => null,
            'nama_custom'   => $namaBarang,
            'jumlah'        => $jumlah,
            'harga_satuan'  => $hargaSatuan,
            'total_harga'   => $totalHarga,
            'status'        => 'Pending',
            'tanggal'       => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('sukses', 'Pesanan berhasil dicatat.');
        return redirect()->to('/admin/pesanan');
    }

    // Function Update & Delete biarkan sama seperti sebelumnya
    public function pesananUpdate()
    {
        $pesananModel = new PesananModel();
        $pesananModel->save([
            'id' => $this->request->getVar('id'),
            'status' => $this->request->getVar('status')
        ]);
        return redirect()->to('/admin/pesanan');
    }

    public function pesananDelete($id)
    {
        $pesananModel = new PesananModel();
        $pesananModel->delete($id);
        session()->setFlashdata('sukses', 'Data pesanan dihapus.');
        return redirect()->to('/admin/pesanan');
    }

    // ----------------------------------------------------------------
    // 3. MANAJEMEN STOK BAHAN
    // ----------------------------------------------------------------

    // Tampilkan Halaman Stok
    public function bahan()
    {
        $model = new BahanModel();
        // Ambil data urut dari yang terbaru
        $data['bahan'] = $model->orderBy('id', 'DESC')->findAll();

        return view('admin/bahan/index', $data);
    }

    // Simpan Bahan Baru
    public function bahanStore()
    {
        $model = new BahanModel();

        $model->save([
            'nama_bahan' => $this->request->getVar('nama_bahan'),
            'jenis'      => $this->request->getVar('jenis'),
            'satuan'     => $this->request->getVar('satuan'),
            'stok'       => $this->request->getVar('stok'),
        ]);

        session()->setFlashdata('sukses', 'Bahan baku berhasil ditambahkan.');
        return redirect()->to('/admin/bahan');
    }

    // Update Bahan (Edit)
    public function bahanUpdate()
    {
        $model = new BahanModel();
        $id = $this->request->getVar('id'); // Ambil ID dari hidden input

        $model->save([
            'id'         => $id,
            'nama_bahan' => $this->request->getVar('nama_bahan'),
            'jenis'      => $this->request->getVar('jenis'),
            'satuan'     => $this->request->getVar('satuan'),
            'stok'       => $this->request->getVar('stok'),
        ]);

        session()->setFlashdata('sukses', 'Data stok berhasil diperbarui.');
        return redirect()->to('/admin/bahan');
    }

    // Hapus Bahan
    public function bahanDelete($id)
    {
        $model = new BahanModel();
        $model->delete($id);

        session()->setFlashdata('sukses', 'Bahan baku berhasil dihapus.');
        return redirect()->to('/admin/bahan');
    }

    // ----------------------------------------------------------------
    // 4. MANAJEMEN PENJAHIT
    // ----------------------------------------------------------------

    public function penjahit()
    {
        $model = new PenjahitModel();
        $data['penjahit'] = $model->orderBy('id', 'DESC')->findAll();

        return view('admin/penjahit/index', $data);
    }

    public function penjahitStore()
    {
        $model = new PenjahitModel();
        $model->save([
            'nama_penjahit' => $this->request->getVar('nama_penjahit'),
            'no_hp'         => $this->request->getVar('no_hp'),
            'alamat'        => $this->request->getVar('alamat'),
        ]);

        session()->setFlashdata('sukses', 'Data penjahit berhasil ditambahkan.');
        return redirect()->to('/admin/penjahit');
    }

    public function penjahitUpdate()
    {
        $model = new PenjahitModel();
        $model->save([
            'id'            => $this->request->getVar('id'),
            'nama_penjahit' => $this->request->getVar('nama_penjahit'),
            'no_hp'         => $this->request->getVar('no_hp'),
            'alamat'        => $this->request->getVar('alamat'),
        ]);

        session()->setFlashdata('sukses', 'Data penjahit berhasil diperbarui.');
        return redirect()->to('/admin/penjahit');
    }

    public function penjahitDelete($id)
    {
        $model = new PenjahitModel();
        $model->delete($id);

        session()->setFlashdata('sukses', 'Data penjahit berhasil dihapus.');
        return redirect()->to('/admin/penjahit');
    }
    // ----------------------------------------------------------------
    // 6. DISTRIBUSI BAHAN KE PENJAHIT (PRODUKSI)
    // ----------------------------------------------------------------

    public function distribusi()
    {
        $distModel     = new DistribusiModel();
        $bahanModel    = new BahanModel();
        $penjahitModel = new PenjahitModel();

        // 1. Ambil semua data mentah dari database
        $rawData = $distModel->getLengkap();

        // 2. LOGIC GROUPING (Pengelompokan)
        // Kita kelompokkan berdasarkan ID Penjahit DAN Waktu Kirim yang sama
        $groupedData = [];

        foreach ($rawData as $row) {
            // Buat kunci unik: idPenjahit_WaktuKirim
            // Contoh: "5_2023-12-01 14:00:00"
            $key = $row['id_penjahit'] . '_' . $row['tgl_kirim'];

            if (!isset($groupedData[$key])) {
                // Jika grup belum ada, buat header grup baru
                $groupedData[$key] = [
                    'nama_penjahit' => $row['nama_penjahit'],
                    'tgl_kirim'     => $row['tgl_kirim'],
                    'items'         => [] // Array kosong untuk menampung item bahan
                ];
            }

            // Masukkan data bahan ke dalam grup tersebut
            $groupedData[$key]['items'][] = $row;
        }

        // 3. Kirim data yang sudah dikelompokkan ke View
        $data['distribusi'] = $groupedData;

        // Data pendukung untuk Dropdown Modal Tambah
        $data['bahan']      = $bahanModel->findAll();
        $data['penjahit']   = $penjahitModel->findAll();

        return view('admin/distribusi/index', $data);
    }

    public function distribusiStore()
    {
        $distModel  = new DistribusiModel();
        $bahanModel = new BahanModel();

        // Ambil data dari Form (Perhatikan: id_bahan & jumlah adalah ARRAY)
        $idPenjahit = $this->request->getVar('id_penjahit');
        $bahanList  = $this->request->getVar('id_bahan'); // Array [1, 3, 5]
        $jumlahList = $this->request->getVar('jumlah');   // Array [10, 5, 2]
        $tglKirim   = date('Y-m-d H:i:s'); // Waktu yang sama untuk satu batch

        // Gunakan Transaksi Database (Agar aman, jika 1 gagal, semua batal)
        $db = \Config\Database::connect();
        $db->transStart();

        // Looping sebanyak item yang dikirim
        for ($i = 0; $i < count($bahanList); $i++) {
            $idBahan = $bahanList[$i];
            $jumlah  = $jumlahList[$i];

            // 1. Cek Stok Bahan di Gudang
            $bahan = $bahanModel->find($idBahan);

            if ($bahan['stok'] < $jumlah) {
                // Rollback (batalkan) jika stok kurang
                session()->setFlashdata('error', 'Gagal! Stok ' . $bahan['nama_bahan'] . ' kurang. Sisa: ' . $bahan['stok']);
                return redirect()->to('/admin/distribusi');
            }

            // 2. Kurangi Stok Bahan
            $bahanModel->update($idBahan, [
                'stok' => $bahan['stok'] - $jumlah
            ]);

            // 3. Simpan ke Tabel Distribusi
            $distModel->save([
                'id_bahan'    => $idBahan,
                'id_penjahit' => $idPenjahit,
                'jumlah'      => $jumlah,
                'status'      => 'Proses',
                'tgl_kirim'   => $tglKirim
            ]);
        }

        $db->transComplete(); // Selesaikan transaksi

        session()->setFlashdata('sukses', 'Semua bahan berhasil dikirim ke penjahit.');
        return redirect()->to('/admin/distribusi');
    }

    public function distribusiSelesai($id)
    {
        $distModel = new DistribusiModel();

        // Update status jadi Selesai
        $distModel->update($id, [
            'status'     => 'Selesai',
            'tgl_terima' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('sukses', 'Status pengerjaan selesai.');
        return redirect()->to('/admin/distribusi');
    }

    public function distribusiDelete($id)
    {
        $distModel = new DistribusiModel();
        $distModel->delete($id);

        session()->setFlashdata('sukses', 'Data distribusi dihapus.');
        return redirect()->to('/admin/distribusi');
    }
}
