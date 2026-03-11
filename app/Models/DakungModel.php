<?php

namespace App\Models;

use CodeIgniter\Model;

class DakungModel extends Model
{
    protected $table = 'dakung';
    protected $primaryKey = 'dakung_id';
    protected $allowedFields = ['nomor_dakung', 'puslit', 'bulan', 'tahun', 'dokumen'];
    protected $useTimestamps = true;
}
