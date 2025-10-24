<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Profile extends BaseController
{
    private $user;

    public function __construct()
    {
        $this->user = service('auth')->getCurrentUser();

        // Verificar si está logueado
        if (!$this->user) {
            redirect()->to('/login')
                     ->with('warning', 'Please login first')
                     ->send();
            exit;
        }
    }

    public function show()
    {
        return view('Profile/show', [
            'user' => $this->user
        ]);
    }

    public function edit()
    {
        $session = session();

        if (!$session->has('can_edit_profile_until') || $session->get('can_edit_profile_until') < time()) {
            return redirect()->to("/profile/authenticate");
        }

        return view('Profile/edit', [
            'user' => $this->user
        ]);
    }

    public function update()
    {
        $validationRules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()
                             ->with('errors', $this->validator->getErrors())
                             ->withInput();
        }

        $this->user->fill($this->request->getPost());

        if (!$this->user->hasChanged()) {
            return redirect()->back()
                             ->with('warning', 'Nothing to update')
                             ->withInput();
        }

        $model = new UserModel();

        if ($model->save($this->user)) {
            session()->remove('can_edit_profile_until');
            return redirect()->to("/profile/show")
                             ->with('info', 'Details updated successfully');
        }

        return redirect()->back()
                         ->with('errors', $model->errors())
                         ->with('warning', 'Invalid data')
                         ->withInput();
    }

    public function editPassword()
    {
        return view('Profile/edit_password');
    }

    public function updatePassword()
    {
        $post = $this->request->getPost();

        $validationRules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()
                             ->with('errors', $this->validator->getErrors())
                             ->withInput();
        }

        if (!$this->user->verifyPassword($post['current_password'])) {
            return redirect()->back()->with('warning', 'Invalid current password');
        }

        $this->user->fill(['password' => $post['new_password']]);

        $model = new UserModel();

        if ($model->save($this->user)) {
            return redirect()->to("/profile/show")->with('info', 'Password updated successfully');
        }

        return redirect()->back()
                         ->with('errors', $model->errors())
                         ->with('warning', 'Invalid data');
    }

    public function authenticate()
    {
        return view('Profile/authenticate');
    }

    public function processAuthenticate()
    {
        $password = $this->request->getPost('password');

        if ($this->user->verifyPassword($password)) {
            session()->set('can_edit_profile_until', time() + 300); // 5 minutos
            return redirect()->to('/profile/edit');
        }

        return redirect()->back()->with('warning', 'Invalid password');
    }

    public function image()
    {
        $filename = $this->user->profile_image ?? 'default.png';
        $path = WRITEPATH . 'uploads/profile_images/' . $filename;

        if (!file_exists($path)) {
            throw new PageNotFoundException('Profile image not found');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $type = $finfo->file($path);

        header("Content-Type: $type");
        header("Content-Length: " . filesize($path));
        readfile($path);
        exit;
    }
}
