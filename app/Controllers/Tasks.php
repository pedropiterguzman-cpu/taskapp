<?php

namespace App\Controllers;

use App\Entities\Task;
use App\Models\TaskModel;

class Tasks extends BaseController
{
    private $model;

    public function __construct()
    {
        $this->model = new TaskModel();
    }

    public function index()
    {
        $tasks = $this->model
            ->where('user_id', session('user_id'))
            ->findAll();

        return view('tasks/index', ['tasks' => $tasks]);
    }

    public function new()
    {
        $task = new Task();
        return view('tasks/new', ['task' => $task]);
    }

    public function create()
    {
        $post = $this->request->getPost();

        // 🔹 Solo validamos "description"
        if (empty($post['description'])) {
            return redirect()->back()->withInput()->with('warning', 'Please fill all required fields');
        }

        $post['user_id'] = session('user_id'); // Asignamos usuario actual

        $task = new Task($post);

        if ($this->model->save($task)) {
            $taskId = $task->id ?? $this->model->getInsertID();
            return redirect()->to("/tasks/{$taskId}")->with('info', 'Task created successfully');
        }

        return redirect()->back()->withInput()->with('warning', 'Invalid data');
    }

    public function show($id)
    {
        $task = $this->getTaskOr404($id);
        return view('tasks/show', ['task' => $task]);
    }

    public function edit($id)
    {
        $task = $this->getTaskOr404($id);
        return view('tasks/edit', ['task' => $task]);
    }

    public function update($id)
    {
        $task = $this->getTaskOr404($id);
        $post = $this->request->getPost();

        // 🔹 Solo validamos "description"
        if (empty($post['description'])) {
            return redirect()->back()->withInput()->with('warning', 'Please fill all required fields');
        }

        $task->fill($post);

        if (!$task->hasChanged()) {
            return redirect()->back()->with('warning', 'Nothing to update');
        }

        if ($this->model->save($task)) {
            return redirect()->to("/tasks/{$id}")->with('info', 'Task updated successfully');
        }

        return redirect()->back()->withInput()->with('warning', 'Invalid data');
    }

    public function delete($id)
    {
        $task = $this->getTaskOr404($id);
        return view('tasks/delete', ['task' => $task]);
    }

    public function destroy($id)
    {
        $task = $this->getTaskOr404($id);
        $this->model->delete($task->id, true);
        return redirect()->to('/tasks')->with('info', 'Task deleted successfully');
    }

    private function getTaskOr404($id)
    {
        $task = $this->model
            ->where('user_id', session('user_id')) // 🔹 solo tareas del usuario actual
            ->find($id);

        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task with ID $id not found");
        }

        return $task;
    }
}
