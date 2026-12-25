<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'homeController::index');


$routes->get('home','homeController::index');
$routes->get('signUpForm','homeController::signUpForm');
$routes->post('signUp','homeController::signUp');
$routes->get('loginForm','homeController::loginForm');
$routes->post('login','homeController::login');
$routes->get('reporterdashboard','homeController::reporterdashboard');
$routes->post('reporterdashboard','homeController::submitReporterData');
$routes->get('reportForm','homeController::reportForm');
$routes->get('logout','homeController::logout');

$routes->get('developerdashboard','homeController::developerdashboard');
$routes->post('claimbug/(:num)','homeController::claimbug/$1');
$routes->post('updateExistingBug/(:num)','homeController::updateExistingBug/$1');

$routes->get('leaddashboard','homeController::leaddashboard');
$routes->get('closeBug/(:num)','homeController::closeBug/$1');
$routes->get('reopenReason/(:num)','homeController::reopenReason/$1');
$routes->post('submitReason/(:num)','homeController::submitReason/$1');

$routes->get('google/login','homeController::googlelogin');
$routes->get('google/callback','homeController::googlecallback');
$routes->get('select-role', 'homeController::selectRole');  
$routes->post('save-role', 'homeController::saveRole');







