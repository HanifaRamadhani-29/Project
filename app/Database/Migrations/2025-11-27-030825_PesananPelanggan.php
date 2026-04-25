<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PesananPelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'nama_pemesan' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'no_hp' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true
            ],
            'id_produk' => [
                'type' => 'INT',
                'unsigned' => true // WAJIB, HARUS COCOK DENGAN katalog.id
            ],
            'jumlah' => [
                'type' => 'INT'
            ],
            'total_harga' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2'
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Pending', 'Lunas', 'Dikirim', 'Selesai'],
                'default' => 'Pending'
            ],
            'tanggal' => [
                'type' => 'DATETIME'
            ]
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey('id_produk', 'katalog', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('pesanan');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan');
    }
}
