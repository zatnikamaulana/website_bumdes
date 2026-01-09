<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Home::index');

// ===== AUTH ROUTES =====
$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::login');           // Halaman login
    $routes->post('login', 'Auth::attemptLogin');   // Proses login
    $routes->get('logout', 'Auth::logout');         // Logout
});

// Routing Admin dengan grouping + filter
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {

    // ===== Dashboard =====
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::index');

    // ===== BERITA =====
    $routes->get('berita', 'Admin::berita');
    $routes->post('berita/save', 'Admin::save');
    $routes->post('berita/update/(:num)', 'Admin::update/$1');
    $routes->get('berita/delete/(:num)', 'Admin::delete/$1');

    // ===== PRODUK =====
    $routes->get('produk', 'Admin::produk');
    $routes->post('produk/save', 'Admin::produkSave');
    $routes->post('produk/update/(:num)', 'Admin::produkUpdate/$1');
    $routes->get('produk/delete/(:num)', 'Admin::produkDelete/$1');

    // Galeri
    $routes->get('galeri', 'Admin::galeri');
    $routes->post('galeri/save', 'Admin::galeriSave');
    $routes->post('galeri/update/(:num)', 'Admin::galeriUpdate/$1');
    $routes->get('galeri/delete/(:num)', 'Admin::galeriDelete/$1');
});

// Routing untuk halaman Kasir + filter
$routes->group('kasir', ['filter' => 'auth:kasir'], function ($routes) {

    $routes->get('/', 'Kasir::index');
    $routes->post('add', 'Kasir::addToCart');
    $routes->get('remove/(:any)', 'Kasir::remove/$1');
    
    // UPDATED: Support both GET and POST for checkout
    $routes->get('checkout', 'Kasir::checkout');
    $routes->post('checkout', 'Kasir::checkout');  // <-- BARIS BARU INI
    
    $routes->get('invoice/(:num)', 'Kasir::invoice/$1');
    $routes->get('riwayat', 'Kasir::riwayat');
    $routes->get('hapus/(:num)', 'Kasir::hapus/$1');
});