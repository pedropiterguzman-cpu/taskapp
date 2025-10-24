<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setAutoRoute(false);
$routes->set404Override();

// ---------------- Home público ----------------
$routes->get('/', 'Home::index');

// ---------------- Login ----------------
$routes->get('login', 'Login::index', ['filter' => 'guest']);
$routes->post('login/create', 'Login::create', ['filter' => 'guest']);

//  logout funcionando con ambas rutas
$routes->get('logout', 'Login::logout', ['filter' => 'login']);
$routes->get('login/logout', 'Login::logout', ['filter' => 'login']);

// ---------------- Signup ----------------
$routes->get('signup', 'Signup::index', ['filter' => 'guest']);
$routes->post('signup/create', 'Signup::create', ['filter' => 'guest']);
$routes->get('signup/success', 'Signup::success', ['filter' => 'guest']);

// ---------------- Tasks (privadas) ----------------
$routes->get('tasks', 'Tasks::index', ['filter' => 'login']);
$routes->get('tasks/new', 'Tasks::new', ['filter' => 'login']);
$routes->post('tasks/create', 'Tasks::create', ['filter' => 'login']);
$routes->get('tasks/(:num)', 'Tasks::show/$1', ['filter' => 'login']);
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1', ['filter' => 'login']);
$routes->post('tasks/update/(:num)', 'Tasks::update/$1', ['filter' => 'login']);
$routes->get('tasks/delete/(:num)', 'Tasks::delete/$1', ['filter' => 'login']);
$routes->post('tasks/destroy/(:num)', 'Tasks::destroy/$1', ['filter' => 'login']);


