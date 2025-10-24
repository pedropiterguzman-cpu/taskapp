<?php

namespace App\Libraries;

use App\Models\UserModel;

/**
 * Clase central de autenticación.
 * Gestiona login, logout, verificación y obtención del usuario actual.
 */
class Authentication
{
    protected $session;
    protected $userModel;

    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
    }

    /**
     * Inicia sesión si las credenciales son correctas.
     */
    public function login(string $email, string $password): bool
    {
        $user = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user->password)) {
            return false;
        }

        $this->session->regenerate();
        $this->session->set([
            'user_id'   => $user->id,
            'user_name' => $user->username,
            'email'     => $user->email,
        ]);

        return true;
    }

    /**
     * Devuelve true si hay usuario logueado.
     */
    public function isLoggedIn(): bool
    {
        return $this->session->has('user_id');
    }

    /**
     * Devuelve el usuario actual o null si no hay sesión.
     */
    public function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return $this->userModel->find($this->session->get('user_id'));
        }
        return null;
    }

    /**
     * Cierra la sesión actual.
     */
    public function logout(): bool
    {
        $this->session->destroy();
        return true;
    }
}

