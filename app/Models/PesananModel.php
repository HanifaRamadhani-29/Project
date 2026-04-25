<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id';

    // PASTIKAN SEMUA KOLOM INI ADA:
    protected $allowedFields = [
        'id_user',
        'nama_pemesan',
        'no_hp',
        'jenis_pesanan',
        'id_produk',
        'nama_custom',
        'jumlah',
        'harga_satuan', // <--- WAJIB ADA
        'total_harga',  // <--- WAJIB ADA
        'status',
        'tanggal'
    ];

    public function getLengkap()
    {
        return $this->select('pesanan.*, pengguna.nama as nama_member, katalog.nama_produk, katalog.gambar')
            ->join('pengguna', 'pengguna.id = pesanan.id_user', 'left')
            ->join('katalog', 'katalog.id = pesanan.id_produk', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->findAll();
    }
}
