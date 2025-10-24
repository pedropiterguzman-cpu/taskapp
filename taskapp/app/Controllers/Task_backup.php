<?php

namespace App\Controllers;

use App\Models\TaskModel;

class Tasks extends BaseController
{
    // Listar todas las tareas
    public function index()
    {
        $model = new TaskModel();
        $tasks = $model->findAll();

        return view('tasks/index', ['tasks' => $tasks]);
    }

    // Mostrar formulario para nueva tarea
    public function new()
    {
        return view('tasks/new');
    }

    // Crear una nueva tarea
    public function create()
    {
        $model = new TaskModel();

        $description = $this->request->getPost('description');

        $result = $model->insert([
            'description' => $description
        ]);

        if ($result === false) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $model->errors())
                             ->with('warning', 'Invalid data');
        }

        return redirect()->to("/tasks/show/$result")
                         ->with('info', 'Task created successfully');
    }

    // Mostrar una tarea específica
    public function show($id)
    {
        $model = new TaskModel();
        $task = $model->find($id);

        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task with ID $id not found");
        }

        return view('tasks/show', ['task' => $task]);
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $model = new TaskModel();
        $task = $model->find($id);

        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task with ID $id not found");
        }

        return view('tasks/edit', ['task' => $task]);
    }

    // Actualizar una tarea
    public function update($id)
    {
        $model = new TaskModel();
        $description = $this->request->getPost('description');

        $result = $model->update($id, [
            'description' => $description
        ]);

        if ($result === false) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $model->errors())
                             ->with('warning', 'Invalid data');
        }

        return redirect()->to("/tasks/show/$id")
                         ->with('info', 'Task updated successfully');
    }
}
