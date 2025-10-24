<?php


namespace App\Database\Migrations;


use CodeIgniter\Database\Migration;


class AddIsActiveToUsers extends Migration

{

    public function up()

    {

        // Añade la columna 'is_active' a la tabla 'users'

        $this->forge->addColumn('users', [

            'is_active' => [

                'type'       => 'BOOLEAN',

                'null'       => false,

                'default'    => false, // Por defecto, los nuevos usuarios no estarán activos hasta que lo confirmemos en el controlador

            ],

        ]);

    }


    public function down()

    {

        // En caso de querer revertir la migración, elimina la columna

        $this->forge->dropColumn('users', 'is_active');

    }

}
