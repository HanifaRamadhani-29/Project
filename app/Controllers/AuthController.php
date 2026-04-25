<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'id' => $user['id'],
                'name' => $user['nama'],
                'role' => $user['peran'],
                'isLoggedIn' => true
            ]);

            // --- LOGIKA PEMISAHAN TAMPILAN ---
            if ($user['peran'] == 'admin') {
                return redirect()->to('/admin/dashboard'); // Ke Tampilan Admin (Sidebar)
            } else {
                return redirect()->to('/customer/area');   // Ke Tampilan User (Navbar Atas)
            }
            // ---------------------------------
        }
        return redirect()->back()->with('error', 'Email atau Password salah.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $model = new UserModel();
        $model->save([
            'name' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'peran' => 'customer'
        ]);
        return redirect()->to('/login')->with('success', 'Registration successful');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
