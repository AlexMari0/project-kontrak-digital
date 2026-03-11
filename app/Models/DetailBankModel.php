<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailBankModel extends Model
{
    protected $table = 'detail_bank';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kontrak_id', 'nama_bank', 'nomor_rekening', 'nama_pemilik_rekening', 'created_at', 'updated_at'];
    
    protected $useTimestamps = true;
}
