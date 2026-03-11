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

class KADIVController extends ResourceController
{

    public function listKadiv()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['Sedang Direview Oleh SDM TI'] = $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI');
        $data['direview oleh SDM & TI'] = $kontrakModel->getByStatus('direview oleh SDM & TI');
        $data['disetujui SDM & TI'] = $kontrakModel->getByStatus('disetujui SDM & TI');
        $data['revisi oleh SDM & TI'] = $kontrakModel->getByStatus('revisi oleh SDM & TI');
        $data['Sedang Direview Oleh RDL'] = $kontrakModel->getByStatus('Sedang Direview Oleh RDL');
        $data['Koreksi Oleh SDM & TI dari RDL'] = $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL');
        $data['Direview Oleh Kadiv'] = $kontrakModel->getByStatus('Direview Oleh Kadiv');
        $data['Koreksi Oleh SDM & TI dari Kadiv'] = $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari Kadiv');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'review_sdm_ti' => $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI'),
            'direview_oleh_SDM_TI' => $kontrakModel->getByStatus('direview oleh SDM & TI'),
            'disetujui_SDM_TI' => $kontrakModel->getByStatus('disetujui SDM & TI'),
            'revisi_oleh_SDM_TI' => $kontrakModel->getByStatus('revisi oleh SDM & TI'),
            'review_rdl' => $kontrakModel->getByStatus('Sedang Direview Oleh RDL'),
            'koreksi_sdm_ti' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL'),
            'review_kadiv' => $kontrakModel->getByStatus('Direview Oleh Kadiv'),
            'revisi_dari_kadiv' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari Kadiv'),
        ];
        return view('Menu/Kontrak/KADIV/list-kontrak-kadiv', $data);
    }

    public function kadiv()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Disetujui Kadiv']);
            }
        }

        return redirect()->to('/list-disetujui-kadiv')->with('success', 'Kontrak Berhasil Disetujui.');
    }

    public function disetujuikadiv()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'disetujui_kadiv' => $kontrakModel->getByStatus('Disetujui Kadiv'),
        ];

        return view('Menu/Kontrak/KADIV/list-disetujui-kadiv', $data);
    }

    public function kirimSEVP()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Direview Oleh SEVP BS']);
            }
        }

        return redirect()->back()->with('success', 'Kontrak Berhasil Dikirim.');
    }

    public function reviewkadiv()
    {
        $kontrakId = $this->request->getPost('kontrak_id');
        $file = $this->request->getFile('document');
        $keterangan = $this->request->getPost('keterangan');

        // Initialize an array to hold the update data
        $updateData = [
            'keterangan' => $keterangan,
            'status' => 'Ditolak Oleh Kadiv'
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Move file to the desired directory
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/documents', $fileName);  // Use FCPATH to ensure the file is saved in public directory

            // Add the document to the update data
            $updateData['document'] = $fileName;
        }

        // Update kontrak with the provided data
        $kontrakModel = new KontrakModel();
        $kontrakModel->update($kontrakId, $updateData);

        // Get updated contract details
        $contract = $kontrakModel->find($kontrakId);

        if (isset($updateData['document'])) {
            // Construct URL for document if a document was uploaded
            $contract['document_url'] = site_url('uploads/documents/' . $contract['document']);
        }

        // Return the updated contract details for the modal
        return redirect()->back()->with('success', 'Review berhasil dikirim.');

        // Handle the error case
        return $this->response->setJSON(['error' => 'File upload failed']);
    }

    public function ditolakkadiv()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['Sedang Direview Oleh SDM TI'] = $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'ditolak_kadiv' => $kontrakModel->getByStatus('Ditolak Oleh Kadiv'),
        ];
        return view('Menu/Kontrak/KADIV/list-ditolak-kadiv', $data);
    }
}
