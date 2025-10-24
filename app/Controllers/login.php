<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Login extends Controller
{
    // Mostrar formulario de login
    public function index()
    {
        helper('form'); // carga helper de formularios
        return view('login/new');
    }

    // Procesar login
    public function create()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user->password)) {
            session()->set([
                'user_id'    => $user->id,
                'user_name'  => $user->username,
                'user_email' => $user->email,
            ]);

            $redirect_url = session('redirect_url') ?? '/';
            session()->remove('redirect_url');

            return redirect()->to($redirect_url)->with('info', 'Login exitoso');
        }

        return redirect()->back()->with('error', 'Email o contraseña incorrecta')->withInput();
    }

    // Cerrar sesión
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('info', 'Has cerrado sesión');
    }
}
