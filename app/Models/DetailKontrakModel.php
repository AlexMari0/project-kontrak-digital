<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailKontrakModel extends Model
{
    protected $table = 'detail_kontrak';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kontrak_id',
        'puslit',
        'divisi_bagian',
        'posisi_kerja',
        'tunjangan_setara_golongan_mkg',
        'nomor_nota_dinas',
        'perihal_nomor_dinas',
        'tanggal_nota_dinas',
        'nomor_kontrak_lama',
        'tanggal_mulai_lama',
        'tanggal_selesai_lama',
        'tanggal_kontrak_dibuat',
        'tanggal_mulai_kontrak',
        'tanggal_selesai_kontrak',
        'tugas_umum_karyawan',
        'jumlah_hari_kerja_perminggu',
        'jumlah_jam_kerja_perminggu',
        'jangka_kontrak_dalam_angka',
        'atasan_evaluator_calon_karyawan',
        'atasan_langsung_calon_karyawan',
        'nilai_kontrak_dalam_angka',
        'nomor_kontrak',
        'nomor_dakung',
        'created_at',
        'updated_at'
    ];
    
    protected $useTimestamps = true;
}
