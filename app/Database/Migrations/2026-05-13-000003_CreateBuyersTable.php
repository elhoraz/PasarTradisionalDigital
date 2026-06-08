<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBuyersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_buyer' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'poin_loyalty' => [
                'type'     => 'INT',
                'default'  => 0,
            ],
            'tanggal_bergabung' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_buyer', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('buyers');
    }

    public function down()
    {
        $this->forge->dropTable('buyers');
    }
}
