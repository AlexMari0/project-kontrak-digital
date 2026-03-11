<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDakungTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'dakung_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nomor_dakung' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'puslit' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'bulan' => [
                'type' => 'VARCHAR',
                'constraint' => 2,
            ],
            'tahun' => [
                'type' => 'YEAR',
            ],
            'dokumen' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->addKey('dakung_id', true);
        $this->forge->createTable('dakung');
    }

    public function down()
    {
        $this->forge->dropTable('dakung');
    }
}
