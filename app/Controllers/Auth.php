<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            return redirect()->to(base_url($role));
        }

        return view('auth/v_login');
    }

    public function attemptLogin()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Username harus diisi'
                ]
            ],
            'password' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Password harus diisi'
                ]
            ],
            'role' => [
                'rules'  => 'required|in_list[admin,kasir]',
                'errors' => [
                    'required' => 'Pilih role terlebih dahulu',
                    'in_list'  => 'Role tidak valid'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $role     = $this->request->getPost('role');

        $userModel = new UserModel();
        $user = $userModel->verifyLogin($username, $password);

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password salah!');
        }

        // Cek apakah role yang dipilih sesuai dengan role user
        if ($user['role'] !== $role) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Role yang dipilih tidak sesuai!');
        }

        // Set session
        $sessionData = [
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'       => $user['role'],
            'logged_in'  => true
        ];

        session()->set($sessionData);

        // Redirect sesuai role
        if ($user['role'] === 'admin') {
            return redirect()->to(base_url('admin'))->with('success', 'Selamat datang, ' . $user['nama_lengkap']);
        } else {
            return redirect()->to(base_url('kasir'))->with('success', 'Selamat datang, ' . $user['nama_lengkap']);
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'))->with('success', 'Anda telah logout');
    }
}
