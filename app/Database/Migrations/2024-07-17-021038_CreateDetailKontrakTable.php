<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailKontrakTable extends Migration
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
            'puslit' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'divisi_bagian' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'posisi_kerja' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'tunjangan_setara_golongan_mkg' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nomor_nota_dinas' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'perihal_nomor_dinas' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'tanggal_nota_dinas' => [
                'type'    => 'DATE',
                'null'    => false,
            ],
            'nomor_kontrak' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nomor_dakung' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nomor_kontrak_lama' => [
                'type'    => 'VARCHAR',
                'constraint' => '100',
                'null'    => true,
            ],
            'tanggal_mulai_lama' => [
                'type'    => 'DATE',
                'null'    => true,
            ],
            'tanggal_selesai_lama' => [
                'type'    => 'DATE',
                'null'    => true,
            ],
            'tanggal_kontrak_dibuat' => [
                'type'    => 'DATE',
                'null'    => false,
            ],
            'tanggal_mulai_kontrak' => [
                'type'    => 'DATE',
                'null'    => false,
            ],
            'tanggal_selesai_kontrak' => [
                'type'    => 'DATE',
                'null'    => false,
            ],
            'tugas_umum_karyawan' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'jumlah_hari_kerja_perminggu' => [
                'type'       => 'INT',
                'null'       => false,
            ],
            'jumlah_jam_kerja_perminggu' => [
                'type'       => 'INT',
                'null'       => false,
            ],
            'jangka_kontrak_dalam_angka' => [
                'type'       => 'INT',
                'null'       => false,
            ],
            'atasan_evaluator_calon_karyawan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'atasan_langsung_calon_karyawan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'nilai_kontrak_dalam_angka' => [
                'type'       => 'FLOAT',
                'constraint' => '15,2',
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

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kontrak_id', 'kontrak', 'kontrak_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('detail_kontrak');
    }

    public function down()
    {
        $this->forge->dropTable('detail_kontrak');
    }
}
