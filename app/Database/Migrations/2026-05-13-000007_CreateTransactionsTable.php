<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_transaction' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_buyer' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_method' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'total_harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'],
                'default'    => 'menunggu_pembayaran',
            ],
            'tanggal_transaction' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'alamat_pengiriman' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'bukti_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id_transaction', true);
        $this->forge->addForeignKey('id_buyer', 'buyers', 'id_buyer', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_method', 'payment_methods', 'id_method', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transactions');
    }

    public function down()
    {
        $this->forge->dropTable('transactions');
    }
}
