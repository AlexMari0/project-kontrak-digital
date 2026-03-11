<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakModel extends Model
{
    protected $table = 'kontrak';
    protected $primaryKey = 'kontrak_id'; // Kolom kunci utama yang benar
    protected $allowedFields = [
        'user_id', 
        'status', 
        'document', 
        'keterangan', 
        'jenis_kontrak',
        'created_at', 
        'updated_at'
    ];

    protected $validationRules = [
        'nomor_ktp' => 'is_unique[data_pribadi.nomor_ktp]',
    ];

    protected $validationMessages = [
        'nomor_ktp' => [
            'is_unique' => 'Nomor KTP sudah terdaftar.',
        ],
    ];

    public function findContractDetails($id = null)
    {
        return $this->select('kontrak.*, data_pribadi.nama_lengkap_calon_karyawan, detail_kontrak.posisi_kerja, detail_kontrak.puslit, detail_kontrak.tanggal_mulai_kontrak, detail_kontrak.tanggal_selesai_kontrak')
            ->join('data_pribadi', 'data_pribadi.kontrak_id = kontrak.kontrak_id', 'left')
            ->join('detail_kontrak', 'detail_kontrak.kontrak_id = kontrak.kontrak_id', 'left')
            ->where('kontrak.kontrak_id', $id)
            ->first();
    }

    public function getByStatus($status)
    {
        return $this->select('kontrak.*, data_pribadi.nama_lengkap_calon_karyawan, data_pribadi.nomor_ktp, detail_kontrak.tanggal_mulai_kontrak, detail_kontrak.tanggal_selesai_kontrak')
            ->join('data_pribadi', 'data_pribadi.kontrak_id = kontrak.kontrak_id', 'left')
            ->join('detail_kontrak', 'detail_kontrak.kontrak_id = kontrak.kontrak_id', 'left')
            ->where('kontrak.status', $status)
            ->findAll();
    }

    public function getByIds(array $ids)
    {
        return $this->select('kontrak.*, data_pribadi.nama_lengkap_calon_karyawan, data_pribadi.nomor_ktp, detail_kontrak.tanggal_mulai_kontrak, detail_kontrak.tanggal_selesai_kontrak, detail_kontrak.posisi_kerja')
            ->join('data_pribadi', 'data_pribadi.kontrak_id = kontrak.kontrak_id', 'left')
            ->join('detail_kontrak', 'detail_kontrak.kontrak_id = kontrak.kontrak_id', 'left')
            ->whereIn('kontrak.kontrak_id', $ids)
            ->findAll();
    }

    public function countByDashboardStatus($status)
    {
        switch ($status) {
            case 'SDM Puslit':
                $contractStatus = 'Draft';
                break;
            case 'SDM&TI':
                $contractStatus = [
                    'Sedang Direview Oleh SDM TI', 
                    'Koreksi Oleh SDM & TI dari RDL', 
                    'Disetujui SDM & TI', 
                    'Ditolak Oleh SEVP BS', 
                    'Ditolak Oleh Kadiv', 
                    'Koreksi Oleh SDM & TI dari Kadiv', 
                    'Koreksi Oleh SDM & TI dari SEVP BS'
                ];
                break;
            case 'RDL':
                $contractStatus = 'Sedang Direview Oleh RDL';
                break;
            case 'KADIV SDM':
                $contractStatus = [
                    'Direview Oleh Kadiv', 
                    'Ditolak Oleh Kadiv', 
                    'Disetujui Kadiv'
                ];
                break;
            case 'SEVP BS':
                $contractStatus = [
                    'Direview Oleh SEVP BS', 
                    'Ditolak Oleh SEVP BS', 
                    'Disetujui SEVP BS', 
                    'Ditandatangani SEVP'
                ];
                break;
            case 'Calon Karyawan':
                $contractStatus = [
                    'Menunggu Persetujuan Calon Karyawan', 
                    'Ditandatangani Oleh Calon Karyawan'
                ];
                break;
            default:
                return 0;
        }

        return $this->whereIn('status', (array) $contractStatus)->countAllResults();
    }

    public function getAllContractsWithDashboardStatus()
    {
        return $this->select('kontrak.*, data_pribadi.nama_lengkap_calon_karyawan, data_pribadi.nomor_ktp, detail_kontrak.tanggal_mulai_kontrak, detail_kontrak.tanggal_selesai_kontrak')
            ->join('data_pribadi', 'data_pribadi.kontrak_id = kontrak.kontrak_id', 'left')
            ->join('detail_kontrak', 'detail_kontrak.kontrak_id = kontrak.kontrak_id', 'left')
            ->findAll();
    }
}