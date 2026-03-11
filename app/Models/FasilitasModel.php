<?php

namespace App\Models;

use CodeIgniter\Model;

class FasilitasModel extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kontrak_id', 'nama_fasilitas', 'created_at', 'updated_at'];
    
    protected $useTimestamps = true;
}
