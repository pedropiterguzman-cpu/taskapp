<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * ================================================================
 *  Controlador Password
 * ---------------------------------------------------------------
 * Gestiona la recuperación y restablecimiento de contraseñas
 * en el sistema. Incluye flujo completo:
 *  - Solicitud de recuperación
 *  - Envío de email con enlace seguro
 *  - Restablecimiento mediante token
 * ================================================================
 */
class Password extends BaseController
{
    /**
     *  Muestra el formulario para solicitar restablecimiento
     */
    public function forgot()
    {
        return view('Password/forgot');
    }

    /**
     *  Procesa la solicitud de restablecimiento
     */
    public function processForgot()
    {
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $user = $model->findByEmail($email);

        if ($user && $user->is_active) {
            // Generar token y guardar usuario actualizado
            $user->startPasswordReset();
            $model->save($user);

            // Enviar correo con enlace de restablecimiento
            $this->sendResetEmail($user);

            return redirect()->to('/password/resetsent');
        }

        // Si el usuario no existe o está inactivo
        return redirect()->back()
            ->with('warning', 'No active user found with that email address')
            ->withInput();
    }

    /**
     *  Muestra vista de confirmación después de solicitar el reset
     */
    public function resetSent()
    {
        return view('Password/reset_sent');
    }

    /**
     * Muestra el formulario de nueva contraseña (si token válido)
     */
    public function reset($token)
    {
        $model = new UserModel();
        $user = $model->getUserForPasswordReset($token);

        if ($user) {
            return view('Password/reset', ['token' => $token]);
        }

        return redirect()->to('/password/forgot')
            ->with('warning', 'Link invalid or has expired. Please try again');
    }

    /**
     *  Procesa el formulario de nueva contraseña
     */
    public function processReset($token)
    {
        $model = new UserModel();
        $user = $model->getUserForPasswordReset($token);

        if ($user) {
            $user->fill($this->request->getPost());

            if ($model->save($user)) {
                // Completa el proceso: limpia token, actualiza usuario
                $user->completePasswordReset();
                $model->save($user);

                return redirect()->to('/password/resetsuccess');
            }

            return redirect()->back()
                ->with('errors', $model->errors())
                ->with('warning', 'Invalid data');
        }

        return redirect()->to('/password/forgot')
            ->with('warning', 'Link invalid or has expired. Please try again');
    }

    /**
     *  Muestra mensaje de éxito
     */
    public function resetSuccess()
    {
        return view('Password/reset_success');
    }

    /**
     *  Envía el email con enlace para restablecer contraseña
     */
    private function sendResetEmail($user)
    {
        $email = service('email');
        $email->setTo($user->email);
        $email->setSubject('🔐 Password Reset');

        // Cargar vista con el enlace (usa el token)
        $message = view('Password/reset_email', [
            'token' => $user->reset_token
        ]);

        $email->setMessage($message);
        $email->send();
    }
}
