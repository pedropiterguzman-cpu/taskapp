<?php
$viewsDir = __DIR__ . '/app/Views';

function processFile($file) {
    $content = file_get_contents($file);

    // ---------------- Enlaces <a href="..."> ----------------
    $content = preg_replace_callback(
        '/<a\s+([^>]*?)href=["\'](?!https?:\/\/|#)([^"\']+)["\']/',
        function($matches) {
            $attrs = $matches[1]; // Otros atributos (style, class, etc.)
            $url = trim($matches[2], '/'); // URL original
            return '<a ' . $attrs . 'href="<?= site_url(\'' . $url . '\') ?>"';
        },
        $content
    );

    // ---------------- Formularios <form action="..."> ----------------
    $content = preg_replace_callback(
        '/<form\s+([^>]*?)action=["\'](?!https?:\/\/|#)([^"\']+)["\']/',
        function($matches) {
            $attrs = $matches[1]; // Otros atributos (method, class, etc.)
            $url = trim($matches[2], '/'); // URL original
            return '<form ' . $attrs . 'action="<?= site_url(\'' . $url . '\') ?>"';
        },
        $content
    );

    file_put_contents($file, $content);
    echo "✅ Procesado: $file\n";
}

function traverseDir($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            traverseDir($path);
        } elseif (pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            processFile($path);
        }
    }
}

traverseDir($viewsDir);
echo "\n🎉 Todos los enlaces y formularios fueron actualizados de forma segura.\n";

