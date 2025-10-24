<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

/**
 * Configuración de filtros globales y personalizados de la aplicación.
 * Los filtros permiten ejecutar lógica antes o después de cada solicitud HTTP.
 */
class Filters extends BaseFilters
{
    /**
     * Alias de filtros para facilitar su uso en rutas o globales.
     * Cada alias apunta a una clase de filtro.
     */
    public array $aliases = [
        // Filtros nativos de CodeIgniter
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // Filtros personalizados
        'login'         => \App\Filters\LoginFilter::class,  // Protege rutas privadas
        'guest'         => \App\Filters\GuestFilter::class,  // Evita que usuarios logueados accedan a login/signup
        'admin'         => \App\Filters\AdminFilter::class,  // Protege rutas de administrador
    ];

    /**
     * Filtros que se ejecutan siempre antes o después de todas las rutas.
     * Aquí puedes activar seguridad general o herramientas de desarrollo.
     */
    public array $required = [
        'before' => [
            // 'forcehttps', // Desactivado para entorno local
        ],
        'after' => [
            'toolbar', // Habilita la barra de depuración en modo desarrollo
        ],
    ];

    /**
     * Filtros globales que se aplican a todas las rutas,
     * a menos que se excluyan específicamente.
     */
    public array $globals = [
        'before' => [
            // Puedes activar 'csrf' si deseas protección global de formularios
            'csrf',
        ],
        'after' => [
            // 'secureheaders', // Se puede habilitar en producción
        ],
    ];

    /**
     * Filtros aplicados según el método HTTP (GET, POST, etc.).
     * Por ahora no se aplican filtros específicos por método.
     */
    public array $methods = [];

    /**
     * Filtros aplicados a rutas específicas.
     */
    public array $filters = [
        // Protege todas las rutas bajo /tasks con el filtro 'login'
        'login' => ['before' => ['tasks', 'tasks/*']],

        // Protege todas las rutas bajo /admin con el filtro 'admin'
        'admin' => ['before' => ['admin', 'admin/*']],
    ];
}
