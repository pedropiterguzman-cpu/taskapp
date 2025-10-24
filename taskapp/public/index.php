<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use CodeIgniter\Boot;
use Config\Paths;

define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

// Cargar Paths.php desde la carpeta correcta
require FCPATH . '../app/Config/Paths.php';

$paths = new Paths();

// ---------------------------
// Forzar Debug Toolbar
// ---------------------------
define('CI_ENVIRONMENT', 'development'); // Forzar entorno desarrollo
define('CI_DEBUG', true);                 // Forzar que la Debug Toolbar aparezca

// Cargar el bootstrap del framework
require $paths->systemDirectory . '/Boot.php';

exit(Boot::bootWeb($paths));

