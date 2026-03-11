<?php namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table      = 'lokasi';
    protected $primaryKey = 'lokasi_id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $allowedFields = ['puslit_id', 'nama_lokasi', 'tanggal_terbentuk'];

    public function getLokasi($id = null)
    {
        if ($id === null) {
            return $this->findAll();
        }

        return $this->asArray()
                    ->where(['lokasi_id' => $id])
                    ->first();
    }

    public function getLokasiWithPuslit()
    {
        $builder = $this->db->table('lokasi');
        $builder->select('lokasi.*, puslit.nama_puslit');
        $builder->join('puslit', 'puslit.puslit_id = lokasi.puslit_id');
        return $builder->get()->getResultArray();
    }
}
