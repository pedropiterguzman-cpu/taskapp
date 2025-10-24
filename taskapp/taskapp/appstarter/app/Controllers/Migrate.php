<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Migrate extends Controller
{
    public function index()
    {
        $migrate = \Config\Services::migrations();
        try {
            $migrate->latest();
            echo "<h2>Migraciones aplicadas correctamente</h2>";
        } catch (\Exception $e) {
            echo "<h2>Error al aplicar migraciones</h2>";
            echo "<pre>" . $e->getMessage() . "</pre>";
        }
    }
}
