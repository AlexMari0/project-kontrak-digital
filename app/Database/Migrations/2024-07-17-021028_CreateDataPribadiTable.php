<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDataPribadiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kontrak_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => false,
            ],
            'nama_lengkap_calon_karyawan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nomor_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => false,
            ],
            'alamat_lengkap' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'tempat_lahir' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nomor_ktp' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'tanggal_lahir' => [
                'type'    => 'DATE',
                'null'    => false,
            ],
            'jenis_kelamin' => [
                'type' => 'ENUM',
                'constraint' => ['Laki-laki', 'Perempuan']
            ],
            'token' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'expired' => [ // New expired field
                'type'       => 'DATETIME',
                'null'       => true, // Make it nullable if not mandatory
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

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kontrak_id', 'kontrak', 'kontrak_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('data_pribadi');
    }

    public function down()
    {
        $this->forge->dropTable('data_pribadi');
    }
}