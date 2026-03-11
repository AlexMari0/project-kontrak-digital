<?php

namespace App\Controllers;

use App\Models\DataPribadiModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function index()
    {
        return view('Auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $authenticatePassword = password_verify($password, $pass);

            if ($authenticatePassword) {
                $ses_data = [
                    'user_id' => $data['user_id'],
                    'username' => $data['username'],
                    'role_id' => $data['role_id'],
                    'email' => $data['email'],
                    'notelp' => $data['notelp'],
                    'nama_puslit' => $data['nama_puslit'], // Pastikan nama_puslit disimpan dalam sesi
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard')->with('success', 'Selamat Datang.');
            } else {
                $session->setFlashdata('error', 'Password salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Username salah');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    public function user()
    {
        return view('Auth/login-user');
    }

    public function login_user()
    {
        $request = \Config\Services::request();
        $nomorKTP = $request->getPost('nomor_ktp');
        $token = $request->getPost('token');
    
        // Validate the input
        if (empty($nomorKTP) || empty($token)) {
            return redirect()->back()->with('error', 'Nomor KTP dan token harus diisi.');
        }
    
        // Load the model
        $dataPribadiModel = new DataPribadiModel();
    
        // Check if the user exists
        $user = $dataPribadiModel->where('nomor_ktp', $nomorKTP)->where('token', $token)->first();
    
        if ($user) {
            // Check if the contract has expired
            $currentDate = date('Y-m-d H:i:s'); // Get the current date and time
            $expiredDate = $user['expired']; // Get the expired date from the database
    
            if ($currentDate > $expiredDate) {
                // The contract is expired
                return redirect()->back()->with('error', 'Kontrak anda sudah expired.');
            }
    
            // Create a session
            session()->set([
                'user_id' => $user['id'],
                'nomor_ktp' => $user['nomor_ktp'],
                'logged_in' => true
            ]);
    
            // Redirect to the user dashboard
            return redirect()->to('/dashboard-user')->with('success', 'Login berhasil.');
        } else {
            // Invalid credentials
            return redirect()->back()->with('error', 'Nomor KTP atau token salah.');
        }
    }
    
    public function logout_user()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login/user');
    }
}
