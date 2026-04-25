<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDistribusis extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'id_bahan' => [
                'type'     => 'INT',
                'unsigned' => true
            ],
            'id_penjahit' => [
                'type'     => 'INT',
                'unsigned' => true
            ],
            'jumlah' => [
                'type' => 'INT',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Proses', 'Selesai'],
                'default'    => 'Proses'
            ],
            'tgl_kirim' => [
                'type' => 'DATETIME',
            ],
            'tgl_terima' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true); // primary key

        // foreign key
        $this->forge->addForeignKey('id_bahan', 'bahan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_penjahit', 'penjahit', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('distribusi');
    }

    public function down()
    {
        // hanya drop tabel distribusi
        $this->forge->dropTable('distribusi');
    }
}
