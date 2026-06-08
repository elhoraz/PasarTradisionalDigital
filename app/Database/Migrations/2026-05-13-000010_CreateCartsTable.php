<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCartsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_cart' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_buyer' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_product' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'kuantitas' => [
                'type'    => 'INT',
                'default' => 1,
            ],
            'tanggal_ditambahkan' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_cart', true);
        $this->forge->addForeignKey('id_buyer', 'buyers', 'id_buyer', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_product', 'products', 'id_product', 'CASCADE', 'CASCADE');
        $this->forge->createTable('carts');
    }

    public function down()
    {
        $this->forge->dropTable('carts');
    }
}
