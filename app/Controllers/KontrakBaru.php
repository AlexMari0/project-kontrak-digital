<?php

// App/Controllers/KontrakBaru.php

namespace App\Controllers;

use App\Models\KontrakModel;
use App\Models\DataPribadiModel;
use App\Models\DetailBankModel;
use App\Models\DetailKontrakModel;
use App\Models\FasilitasModel;
use App\Models\LingkupModel;
use App\Models\DakungModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\PuslitModel;
use CodeIgniter\Controller;
use CodeIgniter\RESTful\ResourceController;

class KontrakBaru extends ResourceController
{

    // K O N T R A K   B A R U
    public function index()
    {
        $session = session();
        $userId = $session->get('user_id');
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $kontrakModels = $kontrakModel->where('user_id', $userId)
            ->where('jenis_kontrak', 'Kontrak Baru');
        $data = [
            'role_id' => $session->get('role_id'),
            'Draft' => $kontrakModels->getByStatus('Draft'),
        ];
        return view('Menu/Kontrak/Kontrak Baru/kontrak-baru', $data);
    }

    public function tambah()
    {
        // Load models
        $puslitModel = new PuslitModel();
        $dakungModel = new DakungModel();
        $dataPribadiModel = new DataPribadiModel(); // Load DataPribadiModel

        // Fetch data from models
        $puslit = $puslitModel->findAll();
        $dakung = $dakungModel->findAll();

        // Get session
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Check if form is submitted
        if ($this->request->getMethod() === 'post') {
            $nomorKtp = $this->request->getPost('nomor_ktp');

            // Check if nomor_ktp already exists
            $existingDataPribadi = $dataPribadiModel->where('nomor_ktp', $nomorKtp)->first();
            if ($existingDataPribadi) {
                // Set flashdata for error message
                $session->setFlashdata('error', 'Nomor KTP ini sudah terdaftar sebelumnya.');
                return redirect()->back()->withInput();
            }

            // Lakukan penyimpanan data jika tidak ada duplikasi
            $dataPribadi = [
                'kontrak_id' => $this->request->getPost('kontrak_id'),
                'nama_lengkap_calon_karyawan' => $this->request->getPost('nama_lengkap_calon_karyawan'),
                'nomor_telepon' => $this->request->getPost('nomor_telepon'),
                'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'nomor_ktp' => $nomorKtp,
                'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ($dataPribadiModel->insert($dataPribadi) === false) {
                // Jika penyimpanan gagal, set flashdata for error message
                $session->setFlashdata('error', 'Gagal menyimpan data. Silakan coba lagi.');
                return redirect()->back()->withInput();
            }

            // Redirect to success page atau halaman lain setelah berhasil menyimpan
            return redirect()->to('/kontrak/success');
        }

        // Prepare data for view
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'puslit' => $puslit,
            'dakung' => $dakung, // Kirim data dakung ke view
        ];

        // Load view with data
        return view('Menu/Kontrak/Kontrak Baru/tambah-baru', $data);
    }


    public function updated()
    {

        $puslitModel = new PuslitModel();
        $puslit = $puslitModel->findAll();

        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
        ];
        return view('Menu/Kontrak/Kontrak Baru/tambah-baru', ['puslit' => $puslit], $data);
    }


    //  V I E W   C O N T R A C T   A S    P D F   F I L E

    public function view($id = null)
    {
        if (!$id) {
            return redirect()->to(site_url('/kontrak-baru'))->with('error', 'Invalid contract ID.');
        }

        $kontrakModel = new KontrakModel();
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $detailBankModel = new DetailBankModel();
        $lingkupModel = new LingkupModel();
        $fasilitasModel = new FasilitasModel();

        $contract = $kontrakModel->find($id);
        if (!$contract) {
            return redirect()->to(site_url('/kontrak-baru'))->with('error', 'Contract not found.');
        }

        $dataPribadi = $dataPribadiModel->where('kontrak_id', $id)->first();
        $detailKontrak = $detailKontrakModel->where('kontrak_id', $id)->first();
        $detailBank = $detailBankModel->where('kontrak_id', $id)->first();
        $detailLingkup = $lingkupModel->where('kontrak_id', $id)->findAll();
        $detailFasilitas = $fasilitasModel->where('kontrak_id', $id)->findAll();

        if (!$dataPribadi || !$detailKontrak || !$detailBank || empty($detailLingkup) || empty($detailFasilitas)) {
            return redirect()->to(site_url('/kontrak-baru'))->with('error', 'Some contract details not found.');
        }

        $data = [
            'contract' => $contract,
            'dataPribadi' => $dataPribadi,
            'detailKontrak' => $detailKontrak,
            'detailBank' => $detailBank,
            'detailLingkup' => $detailLingkup,
            'detailFasilitas' => $detailFasilitas,
            'nama_lengkap_calon_karyawan' => $dataPribadi['nama_lengkap_calon_karyawan'] ?? 'N/A',
        ];

        // Generate PDF
        $pdf = new Dompdf();
        $pdf->setOptions(new Options(['defaultFont' => 'Arial'])); // Set font

        $html = view('Menu/Kontrak/view_kontrak', $data);

        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        // Stream the PDF
        $fileName = "Kontrak_" . preg_replace('/\s+/', '_', $dataPribadi['nama_lengkap_calon_karyawan']) . ".pdf";
        return $pdf->stream($fileName, ["Attachment" => 0]);
    }

    

    public function store()
    {
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();
        $lingkupModel = new LingkupModel();
        $puslitModel = new PuslitModel();

        $session = session();
        $user_id = $session->get('user_id');
        $nama_puslit = $session->get('nama_puslit'); // Ambil nama_puslit dari sesi

        if (!$user_id) {
            return $this->failUnauthorized('User is not logged in');
        }

        $status = $this->request->getPost('submit_action') === 'Draft' ? 'Draft' : 'Draft';

        $currentTime = date('Y-m-d H:i:s');

        // Adding 'jenis_kontrak' field to the data
        $kontrakData = [
            'user_id' => $user_id,
            'jenis_kontrak' => 'Kontrak Baru', // Set jenis_kontrak to 'Kontrak Baru'
            'status' => $status,
            'created_at' => $currentTime,
            'updated_at' => $currentTime,
        ];

        if (!$kontrakModel->save($kontrakData)) {
            return $this->failValidationErrors($kontrakModel->errors());
        }

        // Get the last inserted ID
        $kontrakId = $kontrakModel->insertID();

        $nilaiKontrakInput = $this->request->getPost('nilai_kontrak_dalam_angka');
        $nilaiKontrakClean = str_replace('.', '', $nilaiKontrakInput);
        $nilaiKontrak = (float) $nilaiKontrakClean;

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
            'created_at' => $currentTime,
            'updated_at' => $currentTime,
        ];

        // Validate data pribadi
        if (!$dataPribadiModel->save($dataPribadi)) {
            return $this->failValidationErrors($dataPribadiModel->errors());
        }

        $detailKontrak = [
            'kontrak_id' => $kontrakId,
            'puslit' => $nama_puslit, // Ambil nama_puslit dari sesi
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
            'nomor_kontrak' => $this->request->getPost('nomor_kontrak'),
            'nomor_dakung' => $this->request->getPost('nomor_dakung'),
            'nilai_kontrak_dalam_angka' => $nilaiKontrak,
            'status' => $status,
            'created_at' => $currentTime,
            'updated_at' => $currentTime,
        ];

        $detailBank = [
            'kontrak_id' => $kontrakId,
            'nama_bank' => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
            'nama_pemilik_rekening' => $this->request->getPost('nama_pemilik_rekening'),
            'status' => $status,
            'created_at' => $currentTime,
            'updated_at' => $currentTime,
        ];
        if (!$detailKontrakModel->save($detailKontrak)) {
            return $this->failValidationErrors($detailKontrakModel->errors());
        }
        if (!$detailBankModel->save($detailBank)) {
            return $this->failValidationErrors($detailBankModel->errors());
        }
        $namaFasilitas = $this->request->getPost('nama_fasilitas');
        if (!empty($namaFasilitas)) {
            foreach ($namaFasilitas as $namaFasilitasItem) {
                $fasilitasData = [
                    'kontrak_id' => $kontrakId,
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
        $namaLingkup = $this->request->getPost('nama');
        if (!empty($namaLingkup)) {
            $lingkupData = [];
            foreach ($namaLingkup as $namaLingkupItem) {
                $lingkupData[] = [
                    'kontrak_id' => $kontrakId,
                    'nama' => $namaLingkupItem,
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ];
            }

            if (!$lingkupModel->insertBatch($lingkupData)) {
                return $this->failValidationErrors($lingkupModel->errors());
            }
        }
        $allLingkup = $lingkupModel->where('kontrak_id', $kontrakId)->findAll();
        $data = [
            'allLingkup' => $allLingkup,
        ];

        if ($status === 'Draft') {
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Kontrak berhasil disimpan sebagai draft.');
        } else {
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Kontrak berhasil disimpan.');
        }
    }



    public function edit($id = null)
    {
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();
        $lingkupModel = new LingkupModel();
        $puslitModel = new PuslitModel();
        $dakungModel = new DakungModel();


        $dakung = $dakungModel->findAll();

        $kontrakData = $kontrakModel->find($id);
        $dataPribadi = $dataPribadiModel->where('kontrak_id', $id)->first();
        $detailKontrak = $detailKontrakModel->where('kontrak_id', $id)->first();
        $detailBank = $detailBankModel->where('kontrak_id', $id)->first();
        $fasilitas = $fasilitasModel->where('kontrak_id', $id)->findAll();
        $lingkup = $lingkupModel->where('kontrak_id', $id)->findAll();


        return view('Menu/Kontrak/Kontrak Baru/update-kontrak', [
            'kontrakData' => $kontrakData,
            'dataPribadi' => $dataPribadi,
            'detailKontrak' => $detailKontrak,
            'detailBank' => $detailBank,
            'fasilitas' => $fasilitas,
            'lingkup' => $lingkup,
            'puslit' => $puslitModel->findAll(),
            'mode' => 'edit',// Optional: to differentiate between add and edit mode
            'dakung' => $dakung,
        ]);


    }


    public function update($id = null)
    {
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $fasilitasModel = new FasilitasModel();
        $detailBankModel = new DetailBankModel();
        $kontrakModel = new KontrakModel();
        $lingkupModel = new LingkupModel();
        $puslitModel = new PuslitModel();
        $dakungModel = new DakungModel(); // pastikan model Dakung sudah tersedia

        $session = session();
        $user_id = $session->get('user_id');

        if (!$user_id) {
            return $this->failUnauthorized('User is not logged in');
        }

        $status = $this->request->getPost('submit_action') === 'Draft' ? 'Draft' : 'tersimpan';
        $currentTime = date('Y-m-d H:i:s');

        $kontrakData = [
            'status' => $status,
            'updated_at' => $currentTime,
        ];

        if (!$kontrakModel->update($id, $kontrakData)) {
            return $this->failValidationErrors($kontrakModel->errors());
        }

        $nilaiKontrakInput = $this->request->getPost('nilai_kontrak_dalam_angka');
        $nilaiKontrakClean = str_replace('.', '', $nilaiKontrakInput);
        $nilaiKontrak = (float) $nilaiKontrakClean;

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
            'nomor_kontrak' => $this->request->getPost('nomor_kontrak'),
            'nomor_dakung' => $this->request->getPost('nomor_dakung'),
            'nilai_kontrak_dalam_angka' => $nilaiKontrak,
            'status' => $status,
            'created_at' => $currentTime,
            'updated_at' => $currentTime,
        ];

        $detailBank = [
            'nama_bank' => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
            'nama_pemilik_rekening' => $this->request->getPost('nama_pemilik_rekening'),
            'status' => $status,
            'updated_at' => $currentTime,
        ];

        if (!$dataPribadiModel->where('kontrak_id', $id)->set($dataPribadi)->update()) {
            return $this->failValidationErrors($dataPribadiModel->errors());
        }

        if (!$detailKontrakModel->where('kontrak_id', $id)->set($detailKontrak)->update()) {
            return $this->failValidationErrors($detailKontrakModel->errors());
        }

        if (!$detailBankModel->where('kontrak_id', $id)->set($detailBank)->update()) {
            return $this->failValidationErrors($detailBankModel->errors());
        }

        $fasilitasModel->where('kontrak_id', $id)->delete();
        $namaFasilitas = $this->request->getPost('nama_fasilitas');
        if (!empty($namaFasilitas)) {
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

        $lingkupModel->where('kontrak_id', $id)->delete();
        $lingkupData = [
            [
                'kontrak_id' => $id,
                'nama' => 'Nama Lingkup 1',
                'created_at' => $currentTime,
                'updated_at' => $currentTime,
            ],
            [
                'kontrak_id' => $id,
                'nama' => 'Nama Lingkup 2',
                'created_at' => $currentTime,
                'updated_at' => $currentTime,
            ],
            // ... tambahkan data lingkup lainnya sesuai kebutuhan
        ];

        if (!$lingkupModel->insertBatch($lingkupData)) {
            return $this->failValidationErrors($lingkupModel->errors());
        }

        $dakung = $dakungModel->findAll(); // Mengambil semua data dakung untuk ditampilkan di tampilan

        // Menyiapkan data untuk dikirim ke tampilan
        $data = [
            'dakung' => $dakung,
            'detailKontrak' => $detailKontrakModel->where('kontrak_id', $id)->first()
        ];

        return view('kontrak/update', $data);
    }



    public function deleteDraft($kontrakId)
    {
        $kontrakModel = new KontrakModel();
        $contract = $kontrakModel->find($kontrakId);

        if ($contract && $contract['status'] === 'draft') {
            $kontrakModel->delete($kontrakId);
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Draft berhasil dihapus.');
        } else {
            return redirect()->to(site_url('/kontrak-baru'))->with('error', 'Gagal menghapus draft.');
        }
    }

    public function kontrak()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['Draft'] = $kontrakModel->getByStatus('Draft');
        $data['Sedang Direview Oleh SDM TI'] = $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI');
        $data['Sedang Direview Oleh RDL'] = $kontrakModel->getByStatus('Sedang Direview Oleh RDL');
        $data['Koreksi Oleh SDM & TI dari RDL'] = $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL');
        $data['Disetujui SDM & TI'] = $kontrakModel->getByStatus('Disetujui SDM & TI');
        $data['Direview Oleh Kadiv'] = $kontrakModel->getByStatus('Direview Oleh Kadiv');
        $data['Disetujui Kadiv'] = $kontrakModel->getByStatus('Disetujui Kadiv');
        $data['Ditandatangani SEVP'] = $kontrakModel->getByStatus('Ditandatangani SEVP');
        $data['Ditandatangani Calon Karyawan'] = $kontrakModel->getByStatus('Ditandatangani Calon Karyawan');
        $data = [
            
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'draft' => $kontrakModel->getByStatus('Draft'),
            'review_sdm_ti' => $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI'),
            'review_rdl' => $kontrakModel->getByStatus('Sedang Direview Oleh RDL'),
            'koreksi_sdm_ti' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL'),
            'disetujui_sdm_ti' => $kontrakModel->getByStatus('Disetujui SDM & TI'),
            'review_kadiv' => $kontrakModel->getByStatus('Direview Oleh Kadiv'),
            'Disetujui_Kadiv' => $kontrakModel->getByStatus('Disetujui Kadiv'),
            'SEVP' => $kontrakModel->getByStatus('Ditandatangani SEVP'),
            'ttd_ck' => $kontrakModel->getByStatus('Ditandatangani Calon Karyawan'),
        ];
        return view('Menu/Kontrak/Kontrak Baru/list-kontrak', $data);
    }


    public function dakung()
    {
        $dakungModel = new DakungModel();
        $puslitModel = new PuslitModel(); // Assuming you have a model for the puslit table

        // Fetch all data from dakung table with joined puslit data
        $allDetailDakung = $dakungModel->select('dakung.*, puslit.nama_puslit')
            ->join('puslit', 'dakung.puslit = puslit.puslit_id')
            ->findAll();

        $data = [
            'allDetailDakung' => $allDetailDakung,
        ];

        return view('Menu/Kontrak/Kontrak Baru/dakung', $data);
    }

    public function tambahdakung()
    {

        $puslitModel = new PuslitModel();
        $puslit = $puslitModel->findAll();

        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
        ];
        return view('Menu/Kontrak/Kontrak Baru/tambah-dakung', ['puslit' => $puslit], $data);
    }

    public function storedakung()
    {
        $dakungModel = new DakungModel();

        $file = $this->request->getFile('dokumen');
        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads', $fileName);

            $data = [
                'nomor_dakung' => $this->request->getPost('nomor_dakung'),
                'puslit' => $this->request->getPost('puslit'),
                'bulan' => $this->request->getPost('bulan'),
                'tahun' => $this->request->getPost('tahun'),
                'dokumen' => $fileName,
            ];

            $dakungModel->save($data);

            return redirect()->to('/kontrak-baru/dakung')->with('success', 'Dakung berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat mengunggah dokumen');
    }


}



