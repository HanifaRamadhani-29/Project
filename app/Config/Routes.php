<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::welcome');

// $routes->get('publik/katalog', 'HomeController::index');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('auth/process', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->get('logout', 'AuthController::logout');

// Group Admin
$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'AdminController::dashboard');

    // --- MANAJEMEN KATALOG ---
    // Kiri: URL (Indo)  =>  Kanan: Function Controller (Inggris)
    $routes->get('katalog', 'AdminController::katalog');               // URL: /admin/katalog
    $routes->post('katalog/store', 'AdminController::katalogStore');   // URL: /admin/katalog/simpan
    $routes->get('katalog/delete/(:num)', 'AdminController::katalogDelete/$1'); // URL: /admin/katalog/hapus/1
    $routes->post('katalog/update', 'AdminController::katalogUpdate');

    // --- KELOLA PESANAN (MANUAL INPUT) ---
    $routes->get('pesanan', 'AdminController::pesanan');
    $routes->post('pesanan/store', 'AdminController::pesananStore');
    $routes->post('pesanan/update', 'AdminController::pesananUpdate'); // Update Status
    $routes->get('pesanan/delete/(:num)', 'AdminController::pesananDelete/$1');

    // --- MANAJEMEN STOK BAHAN ---
    // Jika mau URL Indo juga, bisa diganti kiri-nya jadi 'stok-bahan'
    $routes->get('bahan', 'AdminController::bahan');                // Lihat Data
    $routes->post('bahan/store', 'AdminController::bahanStore');     // Simpan Baru
    $routes->post('bahan/update', 'AdminController::bahanUpdate');   // Update Data
    $routes->get('bahan/delete/(:num)', 'AdminController::bahanDelete/$1'); // Hapus Data

    // --- MANAJEMEN PENJAHIT ---
    $routes->get('penjahit', 'AdminController::penjahit');              // Lihat
    $routes->post('penjahit/store', 'AdminController::penjahitStore');  // Simpan
    $routes->post('penjahit/update', 'AdminController::penjahitUpdate'); // Edit
    $routes->get('penjahit/delete/(:num)', 'AdminController::penjahitDelete/$1'); // Hapus

    // --- DISTRIBUSI BAHAN (PRODUKSI) ---
    $routes->get('distribusi', 'AdminController::distribusi');              // Lihat Data
    $routes->post('distribusi/store', 'AdminController::distribusiStore');  // Kirim Bahan
    $routes->post('distribusi/selesai/(:num)', 'AdminController::distribusiSelesai/$1'); // Tandai Selesai
    $routes->get('distribusi/delete/(:num)', 'AdminController::distribusiDelete/$1'); // Hapus

    // --- FITUR LAPORAN ---
    $routes->get('laporan', 'LaporanController::index');       // Halaman Menu Laporan
    $routes->post('laporan/cetak', 'LaporanController::cetak'); // Proses Cetak
});

// GROUP CUSTOMER (Hanya bisa diakses jika login)
$routes->group('customer', ['filter' => 'auth'], function ($routes) {
    $routes->get('area', 'CustomerController::index');
    $routes->get('custom', 'CustomerController::custom');
    $routes->post('order/process', 'CustomerController::processOrder');

    $routes->get('custom', 'CustomerController::custom');
    $routes->post('custom/process', 'CustomerController::processCustom');
});
