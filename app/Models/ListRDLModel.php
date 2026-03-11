<?php

namespace App\Models;

use CodeIgniter\Model;

class ListRDLModel extends Model
{
    protected $table = 'list_rdl';
    protected $primaryKey = 'list_rdl_id';

    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'kontrak_id',
        'status_kontrak',
        'user_id',
        'status',
        'nama_lengkap_calon_karyawan',
        'nomor_telepon',
        'alamat_lengkap',
        'tempat_lahir',
        'nomor_ktp',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_bank',
        'nomor_rekening',
        'nama_pemilik_rekening',
        'puslit',
        'divisi_bagian',
        'posisi_kerja',
        'tunjangan_setara_golongan_mkg',
        'nomor_nota_dinas',
        'perihal_nomor_dinas',
        'tanggal_nota_dinas',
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
        'nama_fasilitas',
        'nama_lingkup',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = '';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
}
