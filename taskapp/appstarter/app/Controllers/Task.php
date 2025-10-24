<?php

namespace App\Controllers;
use App\Models\TaskModel;

class Task extends BaseController
{
    public function index()
    {
        $model = new TaskModel();
        $data = $model->findAll();

        // Carga la vista HTML con la tabla de tareas
        return view('Tasks/index', ['tasks' => $data]);
    }
}
