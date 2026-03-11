<?php

namespace App\Controllers;

use App\Models\KontrakModel;
use App\Models\DataPribadiModel;
use App\Models\DetailBankModel;
use App\Models\DetailKontrakModel;
use App\Models\FasilitasModel;
use CodeIgniter\RESTful\ResourceController;

class Kontrak extends ResourceController
{
    protected $modelName = 'App\Models\KontrakModel';
    protected $format = 'json';

    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound('Kontrak not found');
        }
        return $this->respond($data);
    }

    public function create()
    {
        $input = $this->request->getRawInput();
        if (!$this->model->insert($input)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respondCreated($input);
    }

    public function update($id = null)
    {
        $input = $this->request->getRawInput();
        if (!$this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respond($input);
    }

    public function delete($id = null)
    {
        if (!$this->model->delete($id)) {
            return $this->fail('Failed to delete data');
        }
        return $this->respondDeleted(['id' => $id]);
    }

    /* ==================== Kontrak Baru ==================== */
    public function baru()
    {
        return view('Menu/Kontrak/KontrakBaru/kontrak-baru');  // Ensure this path is correct
    }

    public function tambah_baru()
    {
        return view('Menu/Kontrak/KontrakBaru/tambah-baru');  // Ensure this path is correct
    }

    /* ==================== Kontrak Perpanjangan ==================== */
    public function perpanjangan()
    {
        return view('Menu/Kontrak/KontrakPerpanjangan/kontrak-perpanjangan');  // Ensure this path is correct
    }

    public function tambah_perpanjangan()
    {
        return view('Menu/Kontrak/KontrakPerpanjangan/tambah-perpanjangan');  // Ensure this path is correct
    }

    public function lihat_kontrak()
    {
        return view('Menu/Kontrak/view_kontrak');  // Ensure this path is correct
    }

    public function tambah()
    {
        // Load models
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();

        $user_id = $this->request->getPost('user_id');

        $kontrakData = [
            'user_id' => $user_id,
            'status_kontrak' => $this->request->getPost('status_kontrak'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $kontrakModel->save($kontrakData);  // Insert the data

        // Get the last inserted ID
        $kontrakId = $kontrakModel->insertID();

        // Get form data
        $dataPribadi = [
            'kontrak_id' => $kontrakId,
            'nama_lengkap_calon_karyawan' => $this->request->getPost('nama_lengkap_calon_karyawan'),
            'nomor_telepon' => $this->request->getPost('nomor_telepon'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'nomor_ktp' => $this->request->getPost('nomor_ktp'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // jumlah_hari_kerja_perminggu
        $detailKontrak = [
            'kontrak_id' => $kontrakId,
            'puslit' => $this->request->getPost('puslit'),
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
            'jumlah_hari_kerja_perminggu' => $this->request->getPost('jumlah_hari_kerja_perminggu'),
            'jumlah_jam_kerja_perminggu' => $this->request->getPost('jumlah_jam_kerja_perminggu'),
            'jangka_kontrak_dalam_angka' => $this->request->getPost('jangka_kontrak_dalam_angka'),
            'atasan_evaluator_calon_karyawan' => $this->request->getPost('atasan_evaluator_calon_karyawan'),
            'atasan_langsung_calon_karyawan' => $this->request->getPost('atasan_langsung_calon_karyawan'),
            'nilai_kontrak_dalam_angka' => $this->request->getPost('nilai_kontrak_dalam_angka'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $detailBank = [
            'kontrak_id' => $kontrakId,
            'nama_bank' => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
            'nama_pemilik_rekening' => $this->request->getPost('nama_pemilik_rekening'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Save data to data_pribadi table
        $dataPribadiModel->save($dataPribadi);

        // Save data to detail_kontrak table
        $detailKontrakModel->save($detailKontrak);

        // Save data to detail_bank table
        $detailBankModel->save($detailBank);

        // Handle fasilitas data
        $fasilitas = $this->request->getPost('fasilitas');

        foreach ($fasilitas as $namaFasilitas) {
            $fasilitasData = [
                'kontrak_id' => $kontrakId,
                'nama_fasilitas' => $namaFasilitas,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $fasilitasModel->save($fasilitasData);
        }

        return redirect()->to('Menu/Kontrak/KontrakBaru/tambah-baru');
    }
}
