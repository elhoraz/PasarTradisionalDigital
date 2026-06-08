<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSellersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_seller' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'nama_toko' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'alamat_toko' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'nomor_ktp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'status_verifikasi' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'terverifikasi', 'ditolak'],
                'default'    => 'pending',
            ],
            'foto_toko' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id_seller', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('sellers');
    }

    public function down()
    {
        $this->forge->dropTable('sellers');
    }
}
