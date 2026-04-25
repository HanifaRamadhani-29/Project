<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahStokKeKatalog extends Migration
{
    public function up()
    {
        // Menambahkan kolom 'stok' ke tabel 'katalog'
        $fields = [
            'stok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'harga' // Posisi setelah kolom harga
            ],
        ];
        $this->forge->addColumn('katalog', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('katalog', 'stok');
    }
}
