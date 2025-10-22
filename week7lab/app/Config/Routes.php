<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
use App\Controllers\Comments;
use App\Controllers\Pages;

$routes->get('comments', [Comments::class, 'index']);           // Add this line
$routes->get('comments/(:segment)', [Comments::class, 'show']); // Add this line


$routes->get('pages', [Pages::class, 'index']);
$routes->get('(:segment)', [Pages::class, 'view']);
