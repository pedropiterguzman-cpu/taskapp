<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Signup extends BaseController
{
    public function index()
    {
        helper('form');
        return view('signup/new');
    }

    public function create()
    {
        $userModel = new UserModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $userModel->insert($data);

        return redirect()->to('/login')->with('info', 'Usuario registrado con éxito');
    }
}

