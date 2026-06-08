<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_product' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_seller' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_category' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'nama_product' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'stok' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'satuan' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'pcs',
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'gambar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'nonaktif'],
                'default'    => 'aktif',
            ],
        ]);

        $this->forge->addKey('id_product', true);
        $this->forge->addForeignKey('id_seller', 'sellers', 'id_seller', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_category', 'categories', 'id_category', 'CASCADE', 'CASCADE');
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
