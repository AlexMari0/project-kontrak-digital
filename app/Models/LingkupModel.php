<?php

namespace App\Models;

use CodeIgniter\Model;

class LingkupModel extends Model
{
    protected $table = 'lingkup';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kontrak_id', 'nama', 'created_at', 'updated_at'];

    // Optionally define validation rules here if needed

    public function saveLingkup($data)
    {
        return $this->insert($data);  // Gunakan insert untuk menyimpan data tunggal
    }

    public function saveBatchLingkup($data)
    {
        return $this->insertBatch($data);  // Gunakan insertBatch untuk menyimpan banyak data
    }
}
