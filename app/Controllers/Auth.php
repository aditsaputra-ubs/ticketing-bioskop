<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends AppController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin' : '/pelanggan');
        }

        return $this->render('auth/login', ['title' => 'Login']);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_email'=> $user['email'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to($user['role'] === 'admin' ? '/admin' : '/pelanggan')
            ->with('success', 'Login berhasil. Selamat datang, ' . $user['name'] . '.');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return $this->render('auth/register', ['title' => 'Registrasi']);
    }

    public function storeRegister()
    {
        $rules = [
            'name'                  => 'required|min_length[3]|max_length[100]',
            'email'                 => 'required|valid_email|is_unique[users.email]',
            'password'              => 'required|min_length[6]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'customer',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda berhasil logout.');
    }
}
