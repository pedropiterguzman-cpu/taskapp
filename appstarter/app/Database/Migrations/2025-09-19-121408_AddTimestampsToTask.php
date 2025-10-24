<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToTask extends Migration
{
    public function up()
    {
        // Agregar columnas created_at y updated_at a la tabla 'tasks'
        $fields = [
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null, 
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ],
        ];
        $this->forge->addColumn('tasks', $fields);
    }

    public function down()
    {
        // Eliminar columnas created_at y updated_at
        $this->forge->dropColumn('tasks', ['created_at', 'updated_at']);
    }
}
