<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKatalogs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 100],
            'deskripsi' => ['type' => 'TEXT', 'null' => true],
            'harga' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'gambar' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kategori' => ['type' => 'VARCHAR', 'constraint' => 50],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true); // primary key
        $this->forge->createTable('katalog');
    }

    public function down()
    {
        $this->forge->dropTable('katalog');
    }
}
