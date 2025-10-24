<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['description', 'status'];

    protected $validationRules = [
        'description' => 'required|min_length[3]|max_length[255]',
        'status'      => 'required|in_list[pending,completed]',
    ];
}
