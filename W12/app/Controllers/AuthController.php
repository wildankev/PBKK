<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/admin');
        }

        return view('auth/login', ['title' => 'Admin Login - ShopEase']);
    }

    public function attemptLogin()
    {
        $identifier = trim((string) $this->request->getPost('identifier'));
        $password   = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->groupStart()
            ->where('username', $identifier)
            ->orWhere('email', $identifier)
            ->groupEnd()
            ->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/Email atau password salah.');
        }

        session()->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'email'     => $user['email'],
            'name'      => $user['name'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to('/admin')->with('success', 'Login berhasil. Selamat datang di ShopEase.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari panel admin.');
    }
}
