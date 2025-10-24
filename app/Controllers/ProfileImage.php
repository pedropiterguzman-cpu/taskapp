<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProfileImage extends BaseController
{
    private $user;

    public function __construct()
    {
        $this->user = service('auth')->getCurrentUser();

        if (!$this->user) {
            return redirect()->to('/login')->with('warning', 'Please login first')->send();
            exit;
        }
    }

    /**
     * Muestra el formulario de edición de imagen
     */
    public function edit()
    {
        return view('ProfileImage/edit', [
            'user' => $this->user
        ]);
    }

    /**
     * Actualiza la imagen de perfil
     */
    public function update()
    {
        $file = $this->request->getFile('profile_image');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('warning', 'No file selected or invalid file');
        }

        // Validación básica de extensión
        if (!in_array($file->getExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
            return redirect()->back()->with('warning', 'Invalid file type. Allowed: jpg, jpeg, png, gif');
        }

        $newName = $this->user->id . '_' . time() . '.' . $file->getExtension();
        $file->move(WRITEPATH . 'uploads/profile_images', $newName);

        // Actualizar en la base de datos
        $model = new UserModel();
        $model->updateProfileImage($this->user->id, $newName);

        // Actualizar la entidad actual
        $this->user->profile_image = $newName;

        return redirect()->back()->with('info', 'Profile image updated successfully');
    }

    /**
     * Elimina la imagen de perfil
     */
    public function delete()
    {
        $filename = $this->user->profile_image;

        if (!$filename || $filename === 'default.png') {
            return redirect()->back()->with('warning', 'No profile image to delete');
        }

        $path = WRITEPATH . 'uploads/profile_images/' . $filename;

        if (file_exists($path)) {
            unlink($path);
        }

        // Actualizar la base de datos
        $model = new UserModel();
        $model->updateProfileImage($this->user->id, null);

        // Actualizar la entidad actual
        $this->user->profile_image = null;

        return redirect()->back()->with('info', 'Profile image deleted successfully');
    }
}
