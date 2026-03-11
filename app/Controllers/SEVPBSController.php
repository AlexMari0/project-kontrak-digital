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

class SEVPBSController extends ResourceController
{
    public function listSEVP()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['direview_sevp'] = $kontrakModel->getByStatus('Direview Oleh SEVP BS');
        $data['koreksi_sdm'] = $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari SEVP BS');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'direview_sevp' => $kontrakModel->getByStatus('Direview Oleh SEVP BS'),
            'koreksi_sdm' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari SEVP BS'),
        ];
        return view('Menu/Kontrak/SEVPBS/list-sevp', $data);
    }

    public function reviewsevp()
    {
        $kontrakId = $this->request->getPost('kontrak_id');
        $file = $this->request->getFile('document');
        $keterangan = $this->request->getPost('keterangan');

        // Initialize an array to hold the update data
        $updateData = [
            'keterangan' => $keterangan,
            'status' => 'Ditolak Oleh SEVP BS'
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


    public function ditolaksevp()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['ditolak_sevp'] = $kontrakModel->getByStatus('Ditolak Oleh SEVP BS');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'ditolak_sevp' => $kontrakModel->getByStatus('Ditolak Oleh SEVP BS'),
        ];
        return view('Menu/Kontrak/SEVPBS/list-ditolak-sevp', $data);
    }

    public function SEVP()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'ditandatangani SEVP']);
            }
        }

        return redirect()->back()->with('success', 'Kontrak Telah Ditandatangani.');
    }

    public function listTTD()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'ditandatangani_sevpbs' => $kontrakModel->getByStatus('ditandatangani SEVP'),
        ];

        return view('Menu/Kontrak/SEVPBS/list-tanda-tangan', $data);
    }


    public function editsevpbs($id = null)
    {
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();
        $lingkupModel = new LingkupModel();
        $puslitModel = new PuslitModel();

        $kontrakData = $kontrakModel->find($id);
        if (empty($kontrakData)) {
            return redirect()->to(site_url('/error'))->with('warning', 'Data kontrak tidak ditemukan.');
        }

        $dataPribadi = $dataPribadiModel->where('kontrak_id', $id)->first();
        $detailKontrak = $detailKontrakModel->where('kontrak_id', $id)->first();
        $detailBank = $detailBankModel->where('kontrak_id', $id)->first();
        $fasilitas = $fasilitasModel->where('kontrak_id', $id)->findAll();
        $lingkup = $lingkupModel->where('kontrak_id', $id)->findAll();

        return view('Menu/Kontrak/SDM/edit-sevpbs', [
            'kontrakData' => $kontrakData,
            'dataPribadi' => $dataPribadi,
            'detailKontrak' => $detailKontrak,
            'detailBank' => $detailBank,
            'fasilitas' => $fasilitas,
            'lingkup' => $lingkup,
            'puslit' => $puslitModel->findAll(),
            'mode' => 'edit' // Optional: to differentiate between add and edit mode
        ]);
    }

    public function updatesevpbs($id = null)
    {
        // Load models
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();
        $lingkupModel = new LingkupModel();
        $puslitModel = new PuslitModel();

        // Assume user_id is stored in session
        $session = session();
        $user_id = $session->get('user_id');

        if (!$user_id) {
            return $this->failUnauthorized('User is not logged in');
        }

        // Determine the status based on the button clicked
        $status = $this->request->getPost('submit_action') === 'Koreksi Oleh SDM & TI dari SEVP BS' ? 'Koreksi Oleh SDM & TI dari SEVP BS' : 'Koreksi Oleh SDM & TI dari SEVP BS';

        $currentTime = date('Y-m-d H:i:s');
        $kontrakData = [
            'user_id' => $user_id,
            'status' => $status,
            'updated_at' => $currentTime,
            'document' => null, // Set document to null
            'keterangan' => null, // Set keterangan to null
        ];

        if (!$kontrakModel->update($id, $kontrakData)) {
            return $this->failValidationErrors($kontrakModel->errors());
        }

        $nilaiKontrakInput = $this->request->getPost('nilai_kontrak_dalam_angka');
        $nilaiKontrakClean = str_replace('.', '', $nilaiKontrakInput);
        $nilaiKontrak = (float) $nilaiKontrakClean;

        // Get form data
        $dataPribadi = [
            'nama_lengkap_calon_karyawan' => $this->request->getPost('nama_lengkap_calon_karyawan'),
            'nomor_telepon' => $this->request->getPost('nomor_telepon'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'nomor_ktp' => $this->request->getPost('nomor_ktp'),
            'updated_at' => $currentTime,
        ];

        // Get puslit ID from form and fetch the corresponding name
        $puslitId = $this->request->getPost('puslit');
        $puslit = $puslitModel->find($puslitId);
        $namaPuslit = $puslit['nama_puslit'];

        $detailKontrak = [
            'puslit' => $namaPuslit,
            'divisi_bagian' => $this->request->getPost('divisi_bagian'),
            'posisi_kerja' => $this->request->getPost('posisi_kerja'),
            'tunjangan_setara_golongan_mkg' => $this->request->getPost('tunjangan_setara_golongan_mkg'),
            'nomor_nota_dinas' => $this->request->getPost('nomor_nota_dinas'),
            'perihal_nomor_dinas' => $this->request->getPost('perihal_nomor_dinas'),
            'tanggal_nota_dinas' => $this->request->getPost('tanggal_nota_dinas'),
            'tanggal_kontrak_dibuat' => $this->request->getPost('tanggal_kontrak_dibuat'),
            'tanggal_mulai_kontrak' => $this->request->getPost('tanggal_mulai_kontrak'),
            'tanggal_selesai_kontrak' => $this->request->getPost('tanggal_selesai_kontrak'),
            'tugas_umum_karyawan' => $this->request->getPost('tugas_umum_karyawan'),
            'jumlah_jam_kerja_perminggu' => $this->request->getPost('jumlah_jam_kerja_perminggu'),
            'jangka_kontrak_dalam_angka' => $this->request->getPost('jangka_kontrak_dalam_angka'),
            'atasan_evaluator_calon_karyawan' => $this->request->getPost('atasan_evaluator_calon_karyawan'),
            'atasan_langsung_calon_karyawan' => $this->request->getPost('atasan_langsung_calon_karyawan'),
            'nilai_kontrak_dalam_angka' => $nilaiKontrak,
            'status' => $status,
            'updated_at' => $currentTime,
        ];

        $detailBank = [
            'nama_bank' => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
            'nama_pemilik_rekening' => $this->request->getPost('nama_pemilik_rekening'),
            'status' => $status,
            'updated_at' => $currentTime,
        ];

        // Save data to data_pribadi table
        if (!$dataPribadiModel->update($id, $dataPribadi)) {
            return $this->failValidationErrors($dataPribadiModel->errors());
        }

        // Save data to detail_kontrak table
        if (!$detailKontrakModel->update($id, $detailKontrak)) {
            return $this->failValidationErrors($detailKontrakModel->errors());
        }

        // Save data to detail_bank table
        if (!$detailBankModel->update($id, $detailBank)) {
            return $this->failValidationErrors($detailBankModel->errors());
        }

        // Handle fasilitas data
        $namaFasilitas = $this->request->getPost('nama_fasilitas');
        if (!empty($namaFasilitas)) {
            // Delete existing fasilitas data
            $fasilitasModel->where('kontrak_id', $id)->delete();
            foreach ($namaFasilitas as $namaFasilitasItem) {
                $fasilitasData = [
                    'kontrak_id' => $id,
                    'nama_fasilitas' => $namaFasilitasItem,
                    'status' => $status,
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ];

                if (!$fasilitasModel->save($fasilitasData)) {
                    return $this->failValidationErrors($fasilitasModel->errors());
                }
            }
        }

        $lingkupData = [
            [
                'kontrak_id' => $id,
                'nama' => 'Nama Lingkup 1',
                'updated_at' => $currentTime,
            ],
            [
                'kontrak_id' => $id,
                'nama' => 'Nama Lingkup 2',
                'updated_at' => $currentTime,
            ],
            // ... tambahkan data lingkup lainnya sesuai kebutuhan
        ];

        if (!$lingkupModel->updateBatch($lingkupData, 'kontrak_id')) {
            return $this->failValidationErrors($lingkupModel->errors());
        }

        if ($status === 'Koreksi Oleh SDM & TI dari SEVP BS') {
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Review berhasil diperbarui.');
        }
    }

    public function kirimCKdanSDM()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();
            $dataPribadiModel = new DataPribadiModel();

            // Get the current date and time
            $currentDateTime = date('Y-m-d H:i:s');

            foreach ($selectedContracts as $kontrak_id) {
                // Update contract status
                $kontrakModel->update($kontrak_id, ['status' => 'Menunggu Persetujuan Calon Karyawan']);

                // Generate a unique alphanumeric 8-character token
                $token = $this->generateUniqueToken();

                // Calculate the expired date (7 days from now)
                $expiredDateTime = date('Y-m-d H:i:s', strtotime($currentDateTime . ' +7 days'));

                // Update the data_pribadi table with the token and expired date
                $dataPribadiModel->where('kontrak_id', $kontrak_id)->set([
                    'token' => $token,
                    'expired' => $expiredDateTime
                ])->update();
            }
        }

        return redirect()->to('list-kontrak')->with('success', 'Kontrak Berhasil Dikirim.');
    }


    private function generateUniqueToken($length = 8)
    {
        $token = '';
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'; // Letters and numbers
        $charactersLength = strlen($characters);

        do {
            for ($i = 0; $i < $length; $i++) {
                $token .= $characters[rand(0, $charactersLength - 1)];
            }
        } while ($this->isTokenExists($token));

        return $token;
    }

    private function isTokenExists($token)
    {
        $dataPribadiModel = new DataPribadiModel();
        return $dataPribadiModel->where('token', $token)->countAllResults() > 0;
    }
}
