<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReviewsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_review' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_transaction' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_buyer' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'id_product' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'rating' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'default'  => 5,
            ],
            'komentar' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tanggal_ulasan' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_review', true);
        $this->forge->addForeignKey('id_transaction', 'transactions', 'id_transaction', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_buyer', 'buyers', 'id_buyer', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_product', 'products', 'id_product', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews');
    }

    public function down()
    {
        $this->forge->dropTable('reviews');
    }
}
