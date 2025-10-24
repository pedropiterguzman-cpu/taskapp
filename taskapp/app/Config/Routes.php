<?php

namespace Config;

use Config\Services;

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 * Aquí definimos todas las rutas de la aplicación.
 * Se incluyen rutas públicas y privadas, con filtros para login y guest.
 */

$routes = Services::routes();

// --------------------------------------------------------------------
// Home público
// --------------------------------------------------------------------
// Ruta principal
$routes->get('/', 'Home::index');
// Alias para /home
$routes->get('home', 'Home::index');

// --------------------------------------------------------------------
// Login
// --------------------------------------------------------------------
// Mostrar formulario de login (solo para invitados)
$routes->get('login', 'Login::index', ['filter' => 'guest']);
// Procesar login (solo para invitados)
$routes->post('login/create', 'Login::create', ['filter' => 'guest']);
// Logout (solo para usuarios logueados)
$routes->get('logout', 'Login::logout', ['filter' => 'login']);
$routes->get('login/logout', 'Login::logout', ['filter' => 'login']);

// --------------------------------------------------------------------
// Signup
// --------------------------------------------------------------------
// Mostrar formulario de registro (solo para invitados)
$routes->get('signup', 'Signup::index', ['filter' => 'guest']);
// Procesar registro (solo para invitados)
$routes->post('signup/create', 'Signup::create', ['filter' => 'guest']);
// Pantalla de éxito tras registro
$routes->get('signup/success', 'Signup::success', ['filter' => 'guest']);

// --------------------------------------------------------------------
// Tasks (privadas, requieren login)
// --------------------------------------------------------------------
$routes->get('tasks', 'Tasks::index', ['filter' => 'login']);
$routes->get('tasks/new', 'Tasks::new', ['filter' => 'login']);
$routes->post('tasks/create', 'Tasks::create', ['filter' => 'login']);
$routes->get('tasks/(:num)', 'Tasks::show/$1', ['filter' => 'login']);
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1', ['filter' => 'login']);
$routes->post('tasks/update/(:num)', 'Tasks::update/$1', ['filter' => 'login']);
$routes->get('tasks/delete/(:num)', 'Tasks::delete/$1', ['filter' => 'login']);
$routes->post('tasks/destroy/(:num)', 'Tasks::destroy/$1', ['filter' => 'login']);

// --------------------------------------------------------------------
// Alias opcional
// --------------------------------------------------------------------
// Si alguien pone /taskapp en la URL, mostramos el Home
$routes->get('taskapp', 'Home::index');

/**
 * --------------------------------------------------------------------
 * Fin de rutas personalizadas
 * --------------------------------------------------------------------
 */
