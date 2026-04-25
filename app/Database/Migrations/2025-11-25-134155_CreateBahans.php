<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBahans extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_bahan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'jenis' => ['type' => 'VARCHAR', 'constraint' => 50],
            'satuan' => ['type' => 'VARCHAR', 'constraint' => 20], // Meter, Pcs
            'stok' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true); // primary key
        $this->forge->createTable('bahan');
    }

    public function down()
    {
        $this->forge->dropTable('bahan');
    }
}
