<?php

namespace App\Controllers;

class TestEmail extends BaseController
{
    public function index()
    {
        $email = \Config\Services::email();

        // Reemplaza por tu correo real
      // Remitente explícito
        $email->setFrom('pedropiterguzman@gmail.com', 'TaskApp');
        $email->setTo('pedropiterguzman@gmail.com'); // tu correo real
        $email->setSubject('Prueba desde TaskApp');
        $email->setMessage('<h3>Este es un mensaje de prueba desde TaskApp</h3>');
        if ($email->send()) {
            echo "✅ Correo enviado correctamente.";
        } else {
            echo "<pre>";
            print_r($email->printDebugger(['headers']));
            echo "</pre>";
        }
    }
}
