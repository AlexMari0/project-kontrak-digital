<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PuslitLokasiSeeder extends Seeder
{
    public function run()
    {
        $puslitData = [
            ['nama_puslit' => 'PPKS', 'tanggal_terbentuk' => '2023-01-01'],
            ['nama_puslit' => 'PPKU', 'tanggal_terbentuk' => '2023-02-01'],
            ['nama_puslit' => 'PPKT', 'tanggal_terbentuk' => '2023-03-01'],
            ['nama_puslit' => 'PPKP', 'tanggal_terbentuk' => '2023-04-01'],
            ['nama_puslit' => 'PPKK', 'tanggal_terbentuk' => '2023-05-01'],
            ['nama_puslit' => 'PPKR', 'tanggal_terbentuk' => '2023-06-01']
        ];

        $this->db->table('puslit')->insertBatch($puslitData);

    }
}
