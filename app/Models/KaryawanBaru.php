<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanBaru extends Model
{
    protected $table      = 'karyawan_baru';
    protected $primaryKey = 'id';

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'namaLengkap', 'tempatLahir', 'tanggalLahir', 'jenisKelamin', 'alamatLengkap',
        'nomorTelepon', 'nomorKtp', 'namaBank', 'nomorRekening', 'namaPemilikRekening',
        'tanggalKontrakDibuat', 'nilaiKontrak', 'setaraGolMKG', 'tanggalMulaiKontrak',
        'tanggalSelesaiKontrak', 'jangkaWaktuKontrak', 'tugasUmumKaryawan', 'nomorDinas',
        'tanggalNotaDinas', 'perihalNotaDinas', 'alasanLangsung', 'jamKerjaPerMinggu',
        'atasanEvaluator', 'fasilitas'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
