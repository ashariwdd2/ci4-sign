<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login(): ResponseInterface
    {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password_hash'])) {
            $sessionData = [
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'isLoggedIn'=> true,
            ];
            $session->set($sessionData);
            $session->setFlashdata('success', 'Login successful.');
            return redirect()->to('/dashboard');
        } else {
            $session->setFlashdata('error', 'Invalid email or password.');
            return redirect()->to('/login');
        }
    }

    public function logout(): ResponseInterface
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
