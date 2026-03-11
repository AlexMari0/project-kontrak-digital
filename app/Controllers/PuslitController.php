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

class PuslitController extends ResourceController
{
    public function updatepuslit($id = null)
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
        $status = $this->request->getPost('submit_action') === 'Draft' ? 'Draft' : 'Draft';

        $currentTime = date('Y-m-d H:i:s');
        $kontrakData = [
            'user_id' => $user_id,
            'status' => $status,
            'updated_at' => $currentTime,
            'document' => null, // Set document to null
            'keterangan' => null, // Set keterang   qwan to null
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

        if ($status === 'Draft') {
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Kontrak berhasil di update.');
        }
    }

    public function kirim()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Sedang Direview Oleh SDM TI']);
            }
        }

        return redirect()->to('list-kontrak')->with('success', 'Kontrak Berhasil Dikirim.');
    }
}
