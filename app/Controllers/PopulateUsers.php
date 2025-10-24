<?php
// app/Controllers/Admin/PopulateUsers.php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class PopulateUsers extends BaseController
{
    public function fixUsers()
    {
        $model = new UserModel();
        $users = $model->findAll();

        // Carpeta de imágenes
        $uploadPath = WRITEPATH . 'uploads/profile_images/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Archivo default
        $defaultImageSource = FCPATH . 'assets/default.png';
        $defaultImageTarget = $uploadPath . 'default.png';
        if (!file_exists($defaultImageTarget) && file_exists($defaultImageSource)) {
            copy($defaultImageSource, $defaultImageTarget);
        }

        foreach ($users as $user) {
            $changed = false;

            // Username automático
            if (!$user->username) {
                $user->username = 'user' . $user->id;
                $changed = true;
            }

            // Name automático
            if (!$user->name) {
                $user->name = 'User ' . $user->id;
                $changed = true;
            }

            // Imagen de perfil
            if (!$user->profile_image) {
                $user->profile_image = 'default.png';
                $changed = true;
            }

            // Activar usuario
            if ($user->is_active == 0) {
                $user->is_active = 1;
                $changed = true;
            }

            if ($changed) {
                $model->save($user);
                echo "Usuario ID {$user->id} actualizado.\n";
            }
        }

        echo "Todos los usuarios han sido procesados correctamente.\n";
    }
}
