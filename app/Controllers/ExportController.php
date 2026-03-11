<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use TCPDF;
use App\Models\KontrakModel;

class ExportController extends Controller
{
    private $statusMapping = [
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

    private function mapStatus($contracts)
    {
        foreach ($contracts as &$contract) {
            if (isset($this->statusMapping[$contract['status']])) {
                $contract['dashboard_status'] = $this->statusMapping[$contract['status']];
            } else {
                $contract['dashboard_status'] = 'Unknown';
            }
        }
        return $contracts;
    }

    public function exportExcel()
    {
        $kontrakModel = new KontrakModel();
        $allContracts = $kontrakModel->getAllContractsWithDashboardStatus();
        $allContracts = $this->mapStatus($allContracts);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Lengkap');
        $sheet->setCellValue('C1', 'NIK');
        $sheet->setCellValue('D1', 'Tanggal Mulai Kontrak');
        $sheet->setCellValue('E1', 'Tanggal Berakhir Kontrak');
        $sheet->setCellValue('F1', 'Posisi Kontrak');

        $row = 2;
        foreach ($allContracts as $index => $contract) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $contract['nama_lengkap_calon_karyawan']);
            $sheet->setCellValue('C' . $row, $contract['nomor_ktp']);
            $sheet->setCellValue('D' . $row, $contract['tanggal_mulai_kontrak']);
            $sheet->setCellValue('E' . $row, $contract['tanggal_selesai_kontrak']);
            $sheet->setCellValue('F' . $row, $contract['dashboard_status']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'contracts.xlsx';

        // Clear output buffer
        ob_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }

    public function exportPDF()
    {
        $kontrakModel = new KontrakModel();
        $allContracts = $kontrakModel->getAllContractsWithDashboardStatus();
        $allContracts = $this->mapStatus($allContracts);

        $pdf = new TCPDF();
        $pdf->AddPage();

        $html = '<h4>List Kontrak</h4>
                 <table border="1" cellpadding="3">
                     <tr>
                         <th>No</th>
                         <th>Nama Lengkap</th>
                         <th>NIK</th>
                         <th>Tanggal Mulai Kontrak</th>
                         <th>Tanggal Berakhir Kontrak</th>
                         <th>Posisi Kontrak</th>
                     </tr>';
        foreach ($allContracts as $index => $contract) {
            $html .= '<tr>
                         <td>'. ($index + 1) .'</td>
                         <td>'. $contract['nama_lengkap_calon_karyawan'] .'</td>
                         <td>'. $contract['nomor_ktp'] .'</td>
                         <td>'. $contract['tanggal_mulai_kontrak'] .'</td>
                         <td>'. $contract['tanggal_selesai_kontrak'] .'</td>
                         <td>'. $contract['dashboard_status'] .'</td>
                      </tr>';
        }
        $html .= '</table>';

        $pdf->writeHTML($html);
        $pdf->Output('contracts.pdf', 'D');
    }

    public function exportWord()
    {
        $kontrakModel = new KontrakModel();
        $allContracts = $kontrakModel->getAllContractsWithDashboardStatus();
        $allContracts = $this->mapStatus($allContracts);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $section->addTitle('List Kontrak', 1);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(2000)->addText('No');
        $table->addCell(4000)->addText('Nama Lengkap');
        $table->addCell(2000)->addText('NIK');
        $table->addCell(4000)->addText('Tanggal Mulai Kontrak');
        $table->addCell(4000)->addText('Tanggal Berakhir Kontrak');
        $table->addCell(2000)->addText('Posisi Kontrak');

        foreach ($allContracts as $index => $contract) {
            $table->addRow();
            $table->addCell(2000)->addText($index + 1);
            $table->addCell(4000)->addText($contract['nama_lengkap_calon_karyawan']);
            $table->addCell(2000)->addText($contract['nomor_ktp']);
            $table->addCell(4000)->addText($contract['tanggal_mulai_kontrak']);
            $table->addCell(4000)->addText($contract['tanggal_selesai_kontrak']);
            $table->addCell(2000)->addText($contract['dashboard_status']);
        }

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $filename = 'contracts.docx';

        // Clear output buffer
        ob_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }
}
