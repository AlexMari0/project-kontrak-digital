<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLingkupTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id' => [
            'type' => 'INT',
            'constraint' => 11,
            'unsigned' => true,
            'auto_increment' => true,
        ],
        'kontrak_id' => [  // Tambahkan kolom kontrak_id
            'type' => 'INT',
            'constraint' => 11,
            'unsigned' => true,
        ],
        'nama' => [
            'type' => 'VARCHAR',
            'constraint' => '255',
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addForeignKey('kontrak_id', 'kontrak', 'kontrak_id', 'CASCADE', 'CASCADE');  // Tambahkan foreign key
    $this->forge->createTable('lingkup');
}

public function down()
{
    $this->forge->dropTable('lingkup');
}

}
