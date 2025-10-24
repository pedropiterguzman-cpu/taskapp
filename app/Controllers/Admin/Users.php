<?php 

namespace App\Controllers\Admin;

use App\Entities\User;

class Users extends \App\Controllers\BaseController
{
    private $model;

    public function __construct()
    {
        $this->model = new \App\Models\UserModel;
    }

    // --------------------------------------------------------------------
    // Listado de usuarios (paginación)
    // --------------------------------------------------------------------
    public function index()
    {
        $users = $this->model->orderBy('id')
                             ->paginate(5);

        return view('Admin/Users/index', [
            'users' => $users,
            'pager' => $this->model->pager
        ]);
    }

    // --------------------------------------------------------------------
    // Ver usuario
    // --------------------------------------------------------------------
    public function show($id)
    {
        $user = $this->getUserOr404($id);

        return view('Admin/Users/show', [
            'user' => $user
        ]);
    }

    // --------------------------------------------------------------------
    // Nuevo usuario (formulario)
    // --------------------------------------------------------------------
    public function new()
    {
        $user = new User;

        return view('Admin/Users/new', [
            'user' => $user
        ]);
    }

    // --------------------------------------------------------------------
    // Crear usuario
    // --------------------------------------------------------------------
    public function create()
    {
        $post = $this->request->getPost();

        $user = new User($post);

        // Validar campos
        if (! $this->model->validate($post)) {
            return redirect()->back()
                             ->with('errors', $this->model->errors())
                             ->with('warning', 'Invalid data')
                             ->withInput();
        }

        // Hashear contraseña automáticamente si existe
        if (!empty($post['password'])) {
            $user->setPassword($post['password']);
        }

        // Insertar usuario
        if ($this->model->protect(false)->insert($user)) {
            return redirect()->to("/admin/users/show/{$this->model->insertID}")
                             ->with('info', 'User created successfully');
        }

        return redirect()->back()
                         ->with('errors', $this->model->errors())
                         ->with('warning', 'Failed to create user')
                         ->withInput();
    }

    // --------------------------------------------------------------------
    // Editar usuario (formulario)
    // --------------------------------------------------------------------
    public function edit($id)
    {
        $user = $this->getUserOr404($id);

        return view('Admin/Users/edit', [
            'user' => $user
        ]);
    }

    // --------------------------------------------------------------------
    // Actualizar usuario
    // --------------------------------------------------------------------
    public function update($id)
    {
        $user = $this->getUserOr404($id);
        $post = $this->request->getPost();

        // No modificar contraseña si está vacía
        if (empty($post['password'])) {
            $this->model->disablePasswordValidation();
            unset($post['password'], $post['password_confirmation']);
        } else {
            $user->setPassword($post['password']); // Hashear nueva contraseña
        }

        $user->fill($post);

        if (! $user->hasChanged()) {
            return redirect()->back()
                             ->with('warning', 'Nothing to update')
                             ->withInput();
        }

        // Validar antes de guardar
        if (! $this->model->validate($user->toArray())) {
            return redirect()->back()
                             ->with('errors', $this->model->errors())
                             ->with('warning', 'Invalid data')
                             ->withInput();
        }

        if ($this->model->protect(false)->save($user)) {
            return redirect()->to("/admin/users/show/$id")
                             ->with('info', 'User updated successfully');
        }

        return redirect()->back()
                         ->with('errors', $this->model->errors())
                         ->with('warning', 'Failed to update user')
                         ->withInput();
    }

    // --------------------------------------------------------------------
    // Eliminar usuario
    // --------------------------------------------------------------------
    public function delete($id)
    {
        $user = $this->getUserOr404($id);

        if ($this->request->getMethod() === 'post') {
            $this->model->delete($id);
            return redirect()->to('/admin/users')
                             ->with('info', 'User deleted successfully');
        }

        return view('Admin/Users/delete', [
            'user' => $user
        ]);
    }

    // --------------------------------------------------------------------
    // Buscar usuario o lanzar 404
    // --------------------------------------------------------------------
    private function getUserOr404($id)
    {
        $user = $this->model->where('id', $id)->first();

        if ($user === null) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User with id $id not found");
        }

        return $user;
    }
}
