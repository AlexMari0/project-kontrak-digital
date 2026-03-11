<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKontrakTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kontrak_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'           => false,
            ],
            'user_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => false,
            ],
            'jenis_kontrak' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Kontrak Baru', 'Kontrak Perpanjangan'
                ],
                'null'       => false,
            ],
            'document' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Draft', 'Sedang Direview Oleh SDM TI', 'Sedang Direview Oleh RDL',
                    'Koreksi Oleh SDM & TI dari RDL', 'Disetujui SDM & TI', 'Direview Oleh Kadiv','Direview Oleh SEVP BS','Ditolak Oleh SEVP BS', 'Ditolak Oleh Kadiv', 'Koreksi Oleh SDM & TI dari Kadiv','Koreksi Oleh SDM & TI dari SEVP BS',
                    'Disetujui Kadiv', 'Ditandatangani SEVP','Menunggu Persetujuan Calon Karyawan', 'Ditandatangani Oleh Calon Karyawan', 'Perpanjangan'
                ],
                'default'    => 'Draft',
                'null'       => false,
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => false,
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => false,
            ],
        ]);

        $this->forge->addKey('kontrak_id', true);
        $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kontrak');
    }

    public function down()
    {
        $this->forge->dropTable('kontrak');
    }
}
