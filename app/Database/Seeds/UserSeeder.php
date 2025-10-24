<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new UserModel();

        $data = [
            'name'      => 'Admin',
            'email'     => 'admin@example.com',
            'password'  => password_hash('secret', PASSWORD_DEFAULT), // hash seguro
            'is_active' => true,
            // 'is_admin' no está en $allowedFields, se ignora si protect=true
        ];

        $model->skipValidation(true)  // ignorar validaciones
              ->protect(false)        // permitir insertar cualquier campo
              ->insert($data);

        echo "Usuario Admin insertado correctamente.";
    }
}
