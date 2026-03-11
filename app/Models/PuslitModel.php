<?php 

namespace App\Models;

use CodeIgniter\Model;

class PuslitModel extends Model
{
    protected $table      = 'puslit';
    protected $primaryKey = 'puslit_id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $allowedFields = ['nama_puslit', 'tanggal_terbentuk'];

    public function getPuslit($id = null)
    {
        if ($id === null) {
            return $this->findAll();
        }

        return $this->asArray()
                    ->where(['puslit_id' => $id])
                    ->first();
    }
}
