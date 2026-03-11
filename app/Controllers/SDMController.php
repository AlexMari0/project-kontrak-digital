<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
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

class SDMController extends ResourceController
{
    public function kirimRDL()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Sedang Direview Oleh RDL']);
            }
        }

        return redirect()->to('list-rdl')->with('success', 'Kontrak Berhasil Dikirim.');
    }

    public function rdl()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['direview oleh RDL'] = $kontrakModel->getByStatus('direview oleh RDL');
        $data['direview oleh SDM & TI'] = $kontrakModel->getByStatus('direview oleh SDM & TI');
        $data['disetujui SDM & TI'] = $kontrakModel->getByStatus('disetujui SDM & TI');
        $data['revisi oleh SDM & TI'] = $kontrakModel->getByStatus('revisi oleh SDM & TI');
        $data['disetujui_kadiv'] = $kontrakModel->getByStatus('revisi oleh SDM & TI');
        $data['ditandatangani_sevpbs'] = $kontrakModel->getByStatus('revisi oleh SDM & TI');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'direview_oleh_RDL' => $kontrakModel->getByStatus('direview oleh RDL'),
            'direview_oleh_SDM_TI' => $kontrakModel->getByStatus('direview oleh SDM & TI'),
            'disetujui_SDM_TI' => $kontrakModel->getByStatus('disetujui SDM & TI'),
            'revisi_oleh_SDM_TI' => $kontrakModel->getByStatus('revisi oleh SDM & TI'),
            'disetujui_kadiv' => $kontrakModel->getByStatus('disetujui kadiv'),
            'ditandatangani_sevpbs' => $kontrakModel->getByStatus('ditandatangani SEVP'),
        ];
        return view('Menu/Kontrak/RDL/list-rdl', $data);
    }

    public function kadivsdm()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'disetujui SDM & TI']);
            }
        }

        return redirect()->to('/list-disetujui')->with('success', 'Kontrak Berhasil Disetujui.');
    }

    public function disetujui()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'disetujui_SDM_TI' => $kontrakModel->getByStatus('disetujui SDM & TI'),
        ];

        return view('Menu/Kontrak/SDM/list-disetujui', $data);
    }

    public function kirimkadiv()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'Direview Oleh Kadiv']);
            }
        }

        return redirect()->back()->with('success', 'Kontrak Berhasil Dikirim.');
    }

    public function kirimSDM()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $session = session();

            // Debug untuk memeriksa nilai sesi
            log_message('info', 'Email dari sesi: ' . $session->get('email'));
            log_message('info', 'No Telp dari sesi: ' . $session->get('notelp'));

            $kontrakModel = new KontrakModel();
            $client = \Config\Services::curlrequest();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrak = $kontrakModel->findContractDetails($kontrak_id);

                if ($kontrak) {
                    // Debug data kontrak
                    log_message('info', 'Data Kontrak: ' . print_r($kontrak, true));

                    // Ambil data penyusun dari session
                    $id = $kontrak['user_id'];

                    $pemohon = [
                        'nama' => $session->get('username') ?? 'N/A',
                        'divisi' => 'SDM', // Default value for divisi
                        'email' => $session->get('email') ?? 'N/A', // Pastikan ada nilai default jika kosong
                        'notelp' => $session->get('notelp') ?? 'N/A' // Pastikan ada nilai default jika kosong
                    ];

                    $penyusun = [
                        'nama' => $session->get('username') ?? 'N/A',
                        'divisi' => 'SDM', // Default value for divisi
                        'puslit' => 'KANDIR'
                    ];

                    $created_by = $session->get('username');
                    $id_karyawan = $session->get('user_id');


                    // Debug data penyusun
                    log_message('info', 'Data Penyusun: ' . print_r($penyusun, true));

                    // Judul dan deskripsi
                    $nama_calon_karyawan = $kontrak['nama_lengkap_calon_karyawan'] ?? 'N/A';
                    $posisi_kerja = $kontrak['posisi_kerja'] ?? 'N/A';
                    $puslit = $kontrak['puslit'] ?? 'N/A';

                    $judul = "PERJANJIAN KERJA WAKTU TERTENTU (PKWT) DENGAN " . $nama_calon_karyawan;
                    $deskripsi = "PERJANJIAN KERJA WAKTU TERTENTU (PKWT) ANTARA PT RISET PERKEBUNAN NUSANTARA (PT RPN) DENGAN " . $nama_calon_karyawan . " TENTANG posisi kerja " . $posisi_kerja . " DI " . $puslit;

                    // Generate PDF
                    $pdfContent = $this->generatePdf($kontrak_id);

                    // Data untuk dikirim ke RDL
                    $data = [
                        'id' => '', // Jika ada ID yang harus dikirim, pastikan diisi di sini
                        'pemohon' => $pemohon,
                        'penyusun' => $penyusun,
                        'judul' => $judul,
                        'deskripsi' => $deskripsi,
                        'id_document_type' => 'SP',
                        'file' => 'data:application/pdf;base64,' . base64_encode($pdfContent),
                        'file_2' => null,
                        'status' => '1',
                        'created_by' => $created_by,
                        'id_karyawan' => $id_karyawan,
                    ];

                    // Debug data yang dikirim ke RDL
                    log_message('info', 'Data yang dikirim ke RDL: ' . print_r($data, true));

                    // Kirim data ke sistem RDL
                    try {
                        $response = $client->post('https://rdlegal.rpn.co.id/public/index.php/save-new-request', [
                            'json' => $data
                        ]);

                        // Cek respons dari RDL
                        if ($response->getStatusCode() != 200) {
                            // Gagal mengirim ke RDL, tambahkan log atau lakukan penanganan error
                            log_message('error', 'Gagal mengirim ke RDL untuk kontrak ID: ' . $kontrak_id . ' - Pesan Kesalahan: ' . $response->getBody());
                        } else {
                            // Update status kontrak jika berhasil mengirim ke RDL
                            $kontrakModel->update($kontrak_id, ['status' => 'Sedang Direview Oleh RDL']);
                        }
                    } catch (\Exception $e) {
                        // Tangani kesalahan CURL
                        log_message('error', 'Kesalahan CURL saat mengirim data ke RDL untuk kontrak ID: ' . $kontrak_id . ' - Pesan Kesalahan: ' . $e->getMessage());
                    }
                } else {
                    // Kontrak tidak ditemukan
                    log_message('error', 'Kontrak dengan ID ' . $kontrak_id . ' tidak ditemukan.');
                }
            }
        } else {
            log_message('error', 'Tidak ada kontrak yang dipilih.');
        }

        return redirect()->back()->with('success', 'Kontrak Berhasil Dikirim.');
    }


    private function generatePdf($kontrak_id)
    {
        // Fungsi ini menghasilkan konten PDF
        $kontrakModel = new KontrakModel();
        $dataPribadiModel = new DataPribadiModel();
        $detailKontrakModel = new DetailKontrakModel();
        $detailBankModel = new DetailBankModel();
        $lingkupModel = new LingkupModel();
        $fasilitasModel = new FasilitasModel();

        $contract = $kontrakModel->find($kontrak_id);
        if (!$contract) {
            throw new \Exception('Contract not found.');
        }

        $dataPribadi = $dataPribadiModel->where('kontrak_id', $kontrak_id)->first();
        $detailKontrak = $detailKontrakModel->where('kontrak_id', $kontrak_id)->first();
        $detailBank = $detailBankModel->where('kontrak_id', $kontrak_id)->first();
        $detailLingkup = $lingkupModel->where('kontrak_id', $kontrak_id)->findAll();
        $detailFasilitas = $fasilitasModel->where('kontrak_id', $kontrak_id)->findAll();

        if (!$dataPribadi || !$detailKontrak || !$detailBank || empty($detailLingkup) || empty($detailFasilitas)) {
            throw new \Exception('Some contract details not found.');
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

        return $pdf->output(); // Return the generated PDF content
    }




    public function list_dari_rdl()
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
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'review_sdm_ti' => $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI'),
            'direview_oleh_SDM_TI' => $kontrakModel->getByStatus('direview oleh SDM & TI'),
            'disetujui_SDM_TI' => $kontrakModel->getByStatus('disetujui SDM & TI'),
            'revisi_oleh_SDM_TI' => $kontrakModel->getByStatus('revisi oleh SDM & TI'),
            'review_rdl' => $kontrakModel->getByStatus('Sedang Direview Oleh RDL'),
            'koreksi_sdm_ti' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL'),
        ];
        return view('Menu/Kontrak/SDM/list-dari-rdl', $data);
    }

    public function list_dari_puslit()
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
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'review_sdm_ti' => $kontrakModel->getByStatus('Sedang Direview Oleh SDM TI'),
            'direview_oleh_SDM_TI' => $kontrakModel->getByStatus('direview oleh SDM & TI'),
            'disetujui_SDM_TI' => $kontrakModel->getByStatus('disetujui SDM & TI'),
            'revisi_oleh_SDM_TI' => $kontrakModel->getByStatus('revisi oleh SDM & TI'),
            'review_rdl' => $kontrakModel->getByStatus('Sedang Direview Oleh RDL'),
            'koreksi_sdm_ti' => $kontrakModel->getByStatus('Koreksi Oleh SDM & TI dari RDL'),
        ];
        return view('Menu/Kontrak/SDM/list-dari-puslit', $data);
    }

    public function SDM()
    {
        $selectedContracts = $this->request->getPost('selectedContracts');

        if ($selectedContracts) {
            $kontrakModel = new KontrakModel();

            foreach ($selectedContracts as $kontrak_id) {
                $kontrakModel->update($kontrak_id, ['status' => 'disetujui SDM & TI']);
            }
        }

        return redirect()->back()->with('success', 'Kontrak Telah Disetujui.');
        ;
    }

    public function editsdm($id = null)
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
            return redirect()->to(site_url('/error'))->with('info', 'Data kontrak tidak ditemukan.');
        }

        $dataPribadi = $dataPribadiModel->where('kontrak_id', $id)->first();
        $detailKontrak = $detailKontrakModel->where('kontrak_id', $id)->first();
        $detailBank = $detailBankModel->where('kontrak_id', $id)->first();
        $fasilitas = $fasilitasModel->where('kontrak_id', $id)->findAll();
        $lingkup = $lingkupModel->where('kontrak_id', $id)->findAll();

        return view('Menu/Kontrak/SDM/edit-sdm', [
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

    public function updatesdm($id = null)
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
        $status = $this->request->getPost('submit_action') === 'Koreksi Oleh SDM & TI dari Kadiv' ? 'Koreksi Oleh SDM & TI dari Kadiv' : 'Koreksi Oleh SDM & TI dari Kadiv';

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

        if ($status === 'Koreksi Oleh SDM & TI dari Kadiv') {
            return redirect()->to(site_url('/kontrak-baru'))->with('success', 'Review berhasil diperbarui.');
        }
    }

    public function kadivmenolak()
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
        return view('Menu/Kontrak/SDM/list-ditolak-kadiv', $data);
    }

    public function sevpbsmenolak()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $kontrakModel = new KontrakModel();
        $data['ditolak_sevpbs'] = $kontrakModel->getByStatus('Ditolak Oleh SEVP BS');
        $data = [
            'role_id' => $session->get('role_id'), // Kirim role_id ke view
            'ditolak_sevpbs' => $kontrakModel->getByStatus('Ditolak Oleh SEVP BS'),
        ];
        return view('Menu/Kontrak/SDM/list-ditolak-sevpbs', $data);
    }
}
