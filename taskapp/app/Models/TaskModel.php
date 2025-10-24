<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Task;

class TaskModel extends Model
{
    protected $table      = 'tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'user_id'];
    protected $returnType = Task::class;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}


