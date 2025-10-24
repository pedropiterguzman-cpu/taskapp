<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToTask extends Migration
{
    public function up()
    {
        $fields = [];

        $db = \Config\Database::connect();
        $fieldsInTable = $db->getFieldNames('tasks');

        if (!in_array('created_at', $fieldsInTable)) {
            $fields['created_at'] = [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ];
        }

        if (!in_array('updated_at', $fieldsInTable)) {
            $fields['updated_at'] = [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('tasks', $fields);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('tasks', ['created_at', 'updated_at']);
    }
}


