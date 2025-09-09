<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/', 'AccountController::index');

$routes->setAutoRoute(true);

$routes->get('reservation', to: 'DashboardController::reservation');

// Add the admin group and the new route for fetching user reservations
$routes->group('admin', function ($routes) {
    // Route for fetching user details and their reservations
    $routes->get('get-user-reservations-and-details', 'AdminController::getUserReservationsAndDetails');
});

$routes->post('dashboard/uploadUserProfileImage', 'DashboardController::uploadUserProfileImage');
$routes->post('admin/uploadProfileImage', 'AdminController::uploadProfileImage');