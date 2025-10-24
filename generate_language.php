<?php
/**
 * Script para generar un archivo de idioma inicial Messages.php
 * Escanea todas las vistas y extrae las claves usadas en lang('Messages.key')
 * Guardará un archivo en app/Language/es/Messages.php y app/Language/en/Messages.php
 */

$viewsPath = __DIR__ . '/app/Views';
$languages = ['es', 'en']; // idiomas a generar
$messages = [];

/**
 * Función para recorrer recursivamente las vistas
 */
function scanViews($dir, &$messages) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            scanViews($path, $messages); // llamada recursiva
        } else if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($path);
            // Regex: busca lang('Messages.key')
            preg_match_all("/lang\('Messages\.([a-zA-Z0-9_]+)'\)/", $content, $matches);
            if (!empty($matches[1])) {
                foreach ($matches[1] as $key) {
                    $messages[$key] = $key; // valor por defecto igual a la clave
                }
            }
        }
    }
}

// Escanea todas las vistas
scanViews($viewsPath, $messages);

// Genera archivos por idioma
foreach ($languages as $lang) {
    $langPath = __DIR__ . "/app/Language/$lang";
    if (!is_dir($langPath)) mkdir($langPath, 0777, true);

    $fileContent = "<?php\n\nreturn [\n";
    foreach ($messages as $key => $value) {
        $fileContent .= "    '$key' => '$value',\n";
    }
    $fileContent .= "];\n";

    file_put_contents("$langPath/Messages.php", $fileContent);
    echo "Archivo generado: $langPath/Messages.php\n";
}

echo "✅ Generación de archivos de idioma completada.\n";
