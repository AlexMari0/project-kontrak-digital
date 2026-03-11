<?php

namespace App\Controllers;


use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\KontrakModel;
use App\Models\DataPribadiModel;
use App\Models\DetailBankModel;
use App\Models\DetailKontrakModel;
use App\Models\FasilitasModel;
use App\Models\LingkupModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\PuslitModel;
use CodeIgniter\Controller;
use CodeIgniter\RESTful\ResourceController;

class KaryawanBaruController extends ResourceController
{
    public function kontrakCK()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['menunggu_acc_ck'] = $kontrakModel->getByStatus('Menunggu Persetujuan Calon Karyawan');
        $data['acc_ck'] = $kontrakModel->getByStatus('Ditandatangani Oleh Calon Karyawan');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'menunggu_acc_ck' => $kontrakModel->getByStatus('Menunggu Persetujuan Calon Karyawan'),
            'acc_ck' => $kontrakModel->getByStatus('Ditandatangani Oleh Calon Karyawan'),
        ];
        return view('Menu/Kontrak/USER/kontrak-calon-karyawan', $data);
    }

    public function disetujuick()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Ditandatangani Oleh Calon Karyawan']);
            }
        }

        return redirect()->back()->with('success', 'Kontrak Telah Ditandatangani.');
    }
}
