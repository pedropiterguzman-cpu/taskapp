<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTask extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tasks', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ],
        ]);

        // Agregar clave foránea
        $this->db->simpleQuery("
            ALTER TABLE tasks
            ADD CONSTRAINT fk_tasks_user
            FOREIGN KEY (user_id)
            REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // Eliminar la relación primero
        $this->forge->dropForeignKey('tasks', 'fk_tasks_user');
        $this->forge->dropColumn('tasks', 'user_id');
    }
}

