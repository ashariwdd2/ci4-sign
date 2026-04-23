<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/products', 'ProductController::index'); 
$routes->get('/products/create', 'ProductController::create'); 
$routes->post('/products/store', 'ProductController::store'); 
$routes->get('/products/edit/(:num)', 'ProductController::edit/$1'); 
$routes->post('/products/update/(:num)', 'ProductController::update/$1');
$routes->get('products/delete/(:num)', 'ProductController::delete/$1');
$routes->get('/products/view/(:num)', 'ProductController::view/$1');

$routes->get('/employees', 'EmployeeController::index'); 
$routes->get('/employees/create', 'EmployeeController::create'); 
$routes->post('/employees/store', 'EmployeeController::store'); 

$routes->get('/approvals', 'Api\ApprovalController::index'); 
$routes->get('/approvals/create', 'Api\ApprovalController::create'); 
$routes->post('/approvals/store', 'Api\ApprovalController::store'); 

$routes->post('/approvals/createdata', 'Api\ApprovalController::createdata'); 
$routes->get('/approvals/read', 'Api\ApprovalController::read'); 
//$routes->post('/approvals/createuser', 'Api\ApprovalController::storecreateuser'); 

$routes->get('/login', 'Auth::index'); 
$routes->post('/login', 'Auth::login'); 
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'ReportController::read', ['filter' => 'authfilter']);
$routes->get('report/create', 'ReportController::create', ['filter' => 'authfilter']);
$routes->post('report/store', 'ReportController::store', ['filter' => 'authfilter']);
$routes->get('report/pdf', 'ReportController::generatePDF', ['filter' => 'authfilter']);

$routes->get('/users', 'UserController::list'); 
$routes->get('/users/list', 'UserController::list'); 
$routes->get('/users/create', 'UserController::create'); 
$routes->post('/users/store', 'UserController::store'); 
$routes->get('/users/view/(:num)', 'UserController::view/$1'); 
$routes->post('/users/delete', 'UserController::delete');
$routes->get('/users/edit/(:num)', 'UserController::edit/$1'); 
$routes->post('/users/update/(:num)', 'UserController::update/$1');
$routes->get('users/delete/(:num)', 'UserController::delete/$1');

