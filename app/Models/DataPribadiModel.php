<?php

namespace App\Models;

use CodeIgniter\Model;

class DataPribadiModel extends Model
{
    protected $table = 'data_pribadi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kontrak_id',
        'nama_lengkap_calon_karyawan',
        'nomor_telepon',
        'alamat_lengkap',
        'tempat_lahir',
        'nomor_ktp',
        'tanggal_lahir',
        'jenis_kelamin',
        'token',
        'expired', // Added expired field
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllData()
    {
        return $this->findAll();
    }

    public function getDataByContractId($kontrak_id)
    {
        return $this->where('kontrak_id', $kontrak_id)->first();
    }
}
