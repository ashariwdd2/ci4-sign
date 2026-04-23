<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    public function list()
    {
        $userModel = new \App\Models\UserModel();
        $data['users'] = $userModel->findAll();
        return view('users/list', $data);
    }

    public function create()
    {
        return view('users/create');
    }

    public function store(): ResponseInterface
    {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        $userModel = new \App\Models\UserModel();
        $userModel->insert([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role'          => $role,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
            'user_id'       => session()->get('user_id'),
        ]);

        return redirect()->to('/users')->with('success', 'User created successfully.');
    }

    public function view($id)
    {
        $userModel = new \App\Models\UserModel();
        $data['user'] = $userModel->find($id);
        return view('users/view', $data);
    }   
    public function edit($id)
    {
        $userModel = new \App\Models\UserModel();
        $data['user'] = $userModel->find($id);
        return view('users/edit', $data);
    }
    public function delete()
    {
        $userModel = new \App\Models\UserModel();
        $userModel->delete($this->request->getPost('id'));
        return redirect()->to('/users/list')->with('success', 'User deleted successfully.');
    }
}
