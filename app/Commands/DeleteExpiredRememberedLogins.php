<?php namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\RememberedLoginModel;

class DeleteExpiredRememberedLogins extends BaseCommand
{
    protected $group       = 'Auth';
    protected $name        = 'auth:cleanup';
    protected $description = 'Clears expired remembered login records.';

    public function run(array $params)
    {
        // Encabezado con estilo azul
        CLI::write(' Starting cleanup of expired remembered logins...', 'blue');

        // Instancia del modelo
        $model = new RememberedLoginModel();

        // Ejecutar eliminación
        $rows = $model->deleteExpired();

        // Resultado visual
        CLI::write(" $rows rows deleted.", 'blue');
        CLI::write(' Cleanup finished.', 'green');
    }
}
