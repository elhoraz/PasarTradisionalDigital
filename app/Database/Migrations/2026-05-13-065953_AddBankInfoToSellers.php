<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBankInfoToSellers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('sellers', [
            'nama_bank' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'alamat_toko'
            ],
            'nomor_rekening' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'nama_bank'
            ],
            'qris_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'nomor_rekening'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('sellers', ['nama_bank', 'nomor_rekening', 'qris_image']);
    }
}
