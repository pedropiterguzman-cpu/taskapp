<?php

namespace App\Controllers;

use App\Models\UserModel;

class Signup extends BaseController
{
    /**
     * Mostrar formulario de registro
     */
    public function index()
    {
        return view('signup/new');
    }

    /**
     * Crear nuevo usuario
     */
    public function create()
    {
        $userModel = new UserModel();

        // Validación básica de campos
        if (!$this->validate([
            'name'     => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ])) {
            return redirect()->back()
                             ->with('error', 'Datos inválidos')
                             ->withInput();
        }

        $email    = $this->request->getPost('email');
        $username = $this->request->getPost('name');
        $password = $this->request->getPost('password');

        // Verificar si el email ya existe
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()
                             ->with('error', 'Este email ya está registrado.')
                             ->withInput();
        }

        // Tomar los checkboxes: si no vienen, marcar 0
        $isAdmin  = $this->request->getPost('is_admin') ? 1 : 0;
        $isActive = $this->request->getPost('is_active') ? 1 : 0;

        // Preparar datos para la tabla
        $data = [
            'username'  => $username ?: $email,
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'is_admin'  => $isAdmin,
            'is_active' => $isActive,
        ];

        // Insertar usuario en la base de datos
        if ($userModel->insert($data)) {
            return redirect()->to('/signup/success');
        } else {
            return redirect()->back()
                             ->with('error', 'No se pudo crear la cuenta.')
                             ->withInput();
        }
    }

    /**
     * Mostrar página de registro exitoso
     */
    public function success()
    {
        return view('signup/success');
    }
}
