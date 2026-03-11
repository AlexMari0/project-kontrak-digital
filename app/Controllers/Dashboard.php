<?php

namespace App\Controllers;

use App\Models\DataPribadiModel;
use App\Models\KontrakModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $kontrakModel = new KontrakModel();
        $role_id = $session->get('role_id');
        $data['role_id'] = $role_id;

        // Ambil semua kontrak dengan informasi tambahan
    $allContracts = $kontrakModel->getAllContractsWithDashboardStatus();

    // Pemetaan status kontrak ke status dashboard
    $statusMapping = [
        'Draft' => 'SDM Puslit',
        'Sedang Direview Oleh SDM TI' => 'SDM&TI',
        'Koreksi Oleh SDM & TI dari RDL' => 'SDM&TI',
        'Disetujui SDM & TI' => 'SDM&TI',
        'Ditolak Oleh SEVP BS' => 'SDM&TI',
        'Ditolak Oleh Kadiv' => 'SDM&TI',
        'Koreksi Oleh SDM & TI dari Kadiv' => 'SDM&TI',
        'Koreksi Oleh SDM & TI dari SEVP BS' => 'SDM&TI',
        'Sedang Direview Oleh RDL' => 'RDL',
        'Direview Oleh Kadiv' => 'KADIV SDM',
        'Ditolak Oleh Kadiv' => 'KADIV SDM',
        'Disetujui Kadiv' => 'KADIV SDM',
        'Direview Oleh SEVP BS' => 'SEVP BS',
        'Ditolak Oleh SEVP BS' => 'SEVP BS',
        'Disetujui SEVP BS' => 'SEVP BS',
        'Ditandatangani SEVP' => 'SEVP BS',
        'Menunggu Persetujuan Calon Karyawan' => 'Calon Karyawan',
        'Ditandatangani Oleh Calon Karyawan' => 'Calon Karyawan',
    ];

    // Inisialisasi hitungan untuk card
    $countStatus = [
        'SDM Puslit' => 0,
        'SDM&TI' => 0,
        'RDL' => 0,
        'KADIV SDM' => 0,
        'SEVP BS' => 0,
        'Calon Karyawan' => 0
    ];

    // Proses pemetaan status dan hitung jumlah per status
    foreach ($allContracts as &$contract) {
        if (isset($statusMapping[$contract['status']])) {
            $contract['dashboard_status'] = $statusMapping[$contract['status']];
            $countStatus[$contract['dashboard_status']]++;
        } else {
            $contract['dashboard_status'] = 'Unknown';
        }
    }

    $data['allContracts'] = $allContracts;
    $data['countStatus'] = $countStatus;
        return view('Menu/Dashboard/dashboard', $data);
    }

    public function user_dashboard()
    {
        $dataPribadiModel = new DataPribadiModel();
        $kontrakModel = new KontrakModel();

        $nomorKTP = session()->get('nomor_ktp');

        $dataPribadi = $dataPribadiModel->where('nomor_ktp', $nomorKTP)->first();
        if ($dataPribadi) {
            $kontrakId = $dataPribadi['kontrak_id'];
            $relatedData = $kontrakModel->getByIds([$kontrakId]);
        } else {
            $relatedData = [];
        }

        return view('dashboard-user', [
            'relatedData' => $relatedData
        ]);
    }

    public function setujuiKontrak($kontrak_id)
    {
        $kontrakModel = new KontrakModel();

        // Update status kontrak
        $kontrakModel->update($kontrak_id, ['status' => 'Ditandatangani Oleh Calon Karyawan']);

        return redirect()->to('/dashboard-user')->with('success', 'Kontrak telah disetujui.');
    }
}
