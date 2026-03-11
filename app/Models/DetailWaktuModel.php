<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailWaktuModel extends Model
{
    protected $table = 'detail_waktu';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kontrak_id', 'nama_hari', 'jangka_waktu_kontrak_dalam_huruf', 'tanggal_selesai_dalam_huruf', 'tanggal_mulai_dalam_huruf', 'bulan_selesai_dalam_huruf', 'tahun_selesai_dalam_huruf', 'bulan_mulai_dalam_huruf', 'tahun_mulai_dalam_huruf', 'tahun_dalam_huruf', 'bulan_dalam_huruf', 'tanggal_dalam_huruf', 'hari_kerja_seminggu_dalam_angka', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}
