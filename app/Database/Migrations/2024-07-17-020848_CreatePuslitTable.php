<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePuslitTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'puslit_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_puslit' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'tanggal_terbentuk' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('puslit_id', true);
        $this->forge->createTable('puslit');
    }

    public function down()
    {
        $this->forge->dropTable('puslit');
    }
}
