<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Task extends Entity
{
    protected $attributes = [
        'id' => null,
        'title' => null,
        'description' => null,
        'user_id' => null,
        'created_at' => null,
        'updated_at' => null,
    ];

    protected $dates = ['created_at', 'updated_at'];
    protected $datamap = [];
    protected $casts = [];
}

