<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PuslitModel;
use App\Models\LokasiModel;
use App\Models\UserModel;

class SuperAdmin extends BaseController
{
    public function add_admin()
    {
        $puslitModel = new PuslitModel();
        $lokasiModel = new LokasiModel();
        $userModel = new UserModel();
        $data['puslit'] = $puslitModel->findAll();
        $data['users'] = $userModel->findAll();
        return view('SuperAdmin/add-admin', $data);
    }

    public function save_admin()
    {
        $userModel = new UserModel();
        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_puslit' => $this->request->getPost('nama_puslit'),
            'email' => $this->request->getPost('email'),
            'notelp' => $this->request->getPost('notelp'),
            'role_id' => 2,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $userModel->save($data);

        return redirect()->back();
    }

    public function add_puslit()
    {
        $puslitModel = new PuslitModel();
        $data['puslit'] = $puslitModel->findAll();
        return view('SuperAdmin/add-puslit', $data);
    }

    public function save_puslit()
    {
        $puslitModel = new PuslitModel();
        $data = [
            'nama_puslit' => $this->request->getPost('nama_puslit'),
            'tanggal_terbentuk' => $this->request->getPost('tanggal_terbentuk')
        ];
        $puslitModel->save($data);
        return redirect()->back();
    }
}
