<?php

namespace Config;

use Config\Services;

$routes = Services::routes();

// --------------------------------------------------------------------
// Home público
// --------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

// --------------------------------------------------------------------
// Login
// --------------------------------------------------------------------
$routes->get('login', 'Login::index', ['filter' => 'guest']);
$routes->post('login/create', 'Login::create', ['filter' => 'guest']);
$routes->get('logout', 'Login::logout', ['filter' => 'login']);
$routes->get('login/logout', 'Login::logout', ['filter' => 'login']);

// --------------------------------------------------------------------
// Signup
// --------------------------------------------------------------------
$routes->get('signup', 'Signup::index', ['filter' => 'guest']);
$routes->post('signup/create', 'Signup::create', ['filter' => 'guest']);
$routes->get('signup/success', 'Signup::success', ['filter' => 'guest']);

// --------------------------------------------------------------------
// Tasks (requieren login)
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
// Profile (requiere login)
// --------------------------------------------------------------------
$routes->get('profile/show', 'Profile::show', ['filter' => 'login']);
$routes->get('profile/edit', 'Profile::edit', ['filter' => 'login']);
$routes->post('profile/update', 'Profile::update', ['filter' => 'login']);
$routes->get('profile/editPassword', 'Profile::editPassword', ['filter' => 'login']);
$routes->post('profile/updatePassword', 'Profile::updatePassword', ['filter' => 'login']);
$routes->get('profile/authenticate', 'Profile::authenticate', ['filter' => 'login']);
$routes->post('profile/processAuthenticate', 'Profile::processAuthenticate', ['filter' => 'login']);
$routes->get('profile/image', 'Profile::image', ['filter' => 'login']);

// --------------------------------------------------------------------
// ProfileImage (subir/eliminar foto, requiere login)
// --------------------------------------------------------------------
$routes->get('profileimage/edit', 'ProfileImage::edit', ['filter' => 'login']);
$routes->post('profileimage/update', 'ProfileImage::update', ['filter' => 'login']);
$routes->post('profileimage/delete', 'ProfileImage::delete', ['filter' => 'login']);

// --------------------------------------------------------------------
// Admin Panel (usuarios) - requiere login y ser admin
// --------------------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin'], function($routes) {
    $routes->get('users', 'Users::index');
    $routes->get('users/new', 'Users::new');
    $routes->post('users/create', 'Users::create');
    $routes->get('users/show/(:num)', 'Users::show/$1');
    $routes->get('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/update/(:num)', 'Users::update/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');
    $routes->post('users/delete/(:num)', 'Users::delete/$1');
});

// --------------------------------------------------------------------
// Alias opcional
// --------------------------------------------------------------------
$routes->get('taskapp', 'Home::index');

// --------------------------------------------------------------------
// Password / Recuperación de contraseña (guest)
// --------------------------------------------------------------------
$routes->get('password/forgot', 'Password::forgot', ['filter' => 'guest']);
$routes->post('password/processForgot', 'Password::processForgot', ['filter' => 'guest']);
$routes->get('password/resetsent', 'Password::resetSent', ['filter' => 'guest']);
$routes->get('password/reset/(:segment)', 'Password::reset/$1', ['filter' => 'guest']);
$routes->post('password/processReset/(:segment)', 'Password::processReset/$1', ['filter' => 'guest']);
$routes->get('password/resetsuccess', 'Password::resetSuccess', ['filter' => 'guest']);

// --------------------------------------------------------------------
// Test
// --------------------------------------------------------------------
$routes->get('testemail', 'TestEmail::index');
