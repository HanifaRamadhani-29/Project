<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\BahanModel;
use App\Models\DistribusiModel;

class LaporanController extends BaseController
{
    public function index()
    {
        return view('admin/laporan/index');
    }

    public function cetak()
    {
        $jenis    = $this->request->getVar('jenis_laporan');
        $tglAwal  = $this->request->getVar('tgl_awal');
        $tglAkhir = $this->request->getVar('tgl_akhir');

        $data = [
            'tgl_awal'  => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'jenis'     => $jenis,
            'judul'     => ''
        ];

        // LOGIKA PEMILIHAN DATA
        if ($jenis == 'pesanan') {
            $model = new PesananModel();

            // Ambil data pesanan dalam rentang tanggal
            $data['laporan'] = $model->select('pesanan.*, katalog.nama_produk')
                ->join('katalog', 'katalog.id = pesanan.id_produk', 'left')
                ->where('tanggal >=', $tglAwal . ' 00:00:00')
                ->where('tanggal <=', $tglAkhir . ' 23:59:59')
                ->orderBy('tanggal', 'DESC')
                ->findAll();

            // [FIX] Tambahkan Periode agar tidak error di view cetak_pesanan
            $data['periode'] = date('d M Y', strtotime($tglAwal)) . ' s/d ' . date('d M Y', strtotime($tglAkhir));
            $data['judul'] = 'Laporan Riwayat Pesanan';

            return view('admin/laporan/cetak_pesanan', $data);
        } elseif ($jenis == 'stok') {
            $model = new BahanModel();

            // Stok tidak butuh rentang tanggal (ambil snapshot saat ini)
            $data['laporan'] = $model->findAll();

            // [FIX] Tambahkan Tanggal Cetak
            $data['tanggal'] = date('d F Y');
            $data['judul'] = 'Laporan Sisa Stok Bahan';

            return view('admin/laporan/cetak_stok', $data);
        } elseif ($jenis == 'distribusi') {
            $model = new DistribusiModel();

            // Filter manual query builder
            $data['laporan'] = $model->select('distribusi.*, bahan.nama_bahan, bahan.satuan, penjahit.nama_penjahit')
                ->join('bahan', 'bahan.id = distribusi.id_bahan')
                ->join('penjahit', 'penjahit.id = distribusi.id_penjahit')
                ->where('tgl_kirim >=', $tglAwal . ' 00:00:00')
                ->where('tgl_kirim <=', $tglAkhir . ' 23:59:59')
                ->orderBy('tgl_kirim', 'ASC')
                ->findAll();

            // [FIX] Tambahkan Periode agar tidak error di view cetak_distribusi
            $data['periode'] = date('d M Y', strtotime($tglAwal)) . ' s/d ' . date('d M Y', strtotime($tglAkhir));
            $data['judul'] = 'Laporan Distribusi Penjahit';

            return view('admin/laporan/cetak_distribusi', $data);
        }
    }
}
