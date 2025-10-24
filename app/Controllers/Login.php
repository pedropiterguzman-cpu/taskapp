<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Controlador de Login
 * -------------------
 * Permite iniciar y cerrar sesión, validando:
 *  - Usuario activo
 *  - Contraseña correcta
 *  - Admin o usuario normal
 */
class Login extends BaseController
{
    /**
     * Mostrar formulario de login
     */
    public function index()
    {
        return view('login/index');
    }

    /**
     * Procesar inicio de sesión
     */
    public function create()
    {
        $model = new UserModel();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Buscar usuario por email
        $user = $model->where('email', $email)->first();

        // Validar existencia, activación y contraseña
        if (!$user || !$user->is_active || !password_verify($password, $user->password)) {
            return redirect()->back()
                             ->with('warning', 'Usuario no encontrado, inactivo o contraseña incorrecta')
                             ->withInput();
        }

        // Guardar sesión
        session()->set([
            'user_id'    => $user->id,
            'user_email' => $user->email,
            'user_name'  => $user->username ?? $user->email,
            'is_admin'   => $user->is_admin,   // permite mostrar panel admin
            'isLoggedIn' => true
        ]);

        return redirect()->to('/')->with('success', 'Bienvenido, ' . ($user->username ?? $user->email));
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('info', 'Sesión cerrada correctamente');
    }
}
