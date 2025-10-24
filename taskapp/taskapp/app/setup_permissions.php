<?php
/**
 * Script de configuración de permisos para TaskApp CI4
 * Crea la carpeta de sesiones y asigna permisos correctos.
 */

$writablePath = __DIR__ . '/../writable/session';

// Crear carpeta si no existe
if (!is_dir($writablePath)) {
    mkdir($writablePath, 0777, true);
    echo "Carpeta de sesiones creada en: $writablePath\n";
} else {
    echo "La carpeta de sesiones ya existe: $writablePath\n";
}

// Asignar permisos recursivamente
chmod(__DIR__ . '/../writable', 0777);
echo "Permisos recursivos asignados a writable\n";

// Cambiar propietario a tu usuario (opcional si Apache lo necesita)
// exec('sudo chown -R www-data:www-data ' . __DIR__ . '/../writable');

echo "¡Configuración completada!\n";
