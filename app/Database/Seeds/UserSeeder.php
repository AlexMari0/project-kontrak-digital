<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'superadmin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 1, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKS',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppks',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKS',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppku',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKU',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppkt',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKT',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppkp',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKP',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppkk',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKK',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ppkr',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 2, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKR',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'sdmti',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 3, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => 'PPKS',
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'kadivsdm',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 4, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => null,
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'SEVPBS',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role_id' => 5, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => null,
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'user',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role_id' => 6, // Sesuaikan dengan role_id yang ada di tabel roles
                'email' => 'triadityadarmadi@gmail.com',
                'nama_puslit' => null,
                'notelp' => '0822197247',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
