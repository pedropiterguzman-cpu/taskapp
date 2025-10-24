<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

/**
 * Evita acceso a rutas privadas si no hay sesión activa.
 */
class LoginFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = service('auth');
        if (!$auth->isLoggedIn()) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login')->with('info', 'Por favor inicia sesión primero.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hay acción post-solicitud
    }
}

