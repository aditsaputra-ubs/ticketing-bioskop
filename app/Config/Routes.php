<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Publik
$routes->get('/', 'Home::index');
$routes->get('film/(:num)', 'Home::movieDetail/$1');
$routes->get('film/cari', 'Home::search');
$routes->get('tiket/(:any)', 'Home::ticket/$1');
$routes->get('testdb', 'Testdb::index');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::storeRegister');
$routes->get('logout', 'Auth::logout');

// Midtrans Notification Handler
$routes->post('payment/notification', 'Customer::paymentNotification');

// Pelanggan
$routes->get('pelanggan', 'Customer::dashboard');
$routes->get('pelanggan/booking', 'Customer::bookings');
$routes->get('pelanggan/booking/buat/(:num)', 'Customer::bookingForm/$1');
$routes->post('pelanggan/booking/simpan', 'Customer::storeBooking');
$routes->get('pelanggan/booking/(:num)', 'Customer::bookingDetail/$1');
$routes->get('pelanggan/pembayaran/(:num)', 'Customer::paymentForm/$1');
$routes->post('pelanggan/pembayaran/snap/(:num)', 'Customer::createSnapTransaction/$1');
$routes->post('pelanggan/pembayaran/cek/(:num)', 'Customer::checkPayment/$1');

// Admin - Dashboard
$routes->get('admin', 'Admin::index');

// Admin - Kategori
$routes->get('admin/kategori', 'Admin::categories');
$routes->get('admin/kategori/tambah', 'Admin::categoryCreate');
$routes->post('admin/kategori/simpan', 'Admin::categoryStore');
$routes->get('admin/kategori/edit/(:num)', 'Admin::categoryEdit/$1');
$routes->post('admin/kategori/update/(:num)', 'Admin::categoryUpdate/$1');
$routes->post('admin/kategori/hapus/(:num)', 'Admin::categoryDelete/$1');

// Admin - Theater
$routes->get('admin/theater', 'Admin::theaters');
$routes->get('admin/theater/tambah', 'Admin::theaterCreate');
$routes->post('admin/theater/simpan', 'Admin::theaterStore');
$routes->get('admin/theater/edit/(:num)', 'Admin::theaterEdit/$1');
$routes->post('admin/theater/update/(:num)', 'Admin::theaterUpdate/$1');
$routes->post('admin/theater/hapus/(:num)', 'Admin::theaterDelete/$1');

// Admin - Film
$routes->get('admin/film', 'Admin::movies');
$routes->get('admin/film/tambah', 'Admin::movieCreate');
$routes->post('admin/film/simpan', 'Admin::movieStore');
$routes->get('admin/film/edit/(:num)', 'Admin::movieEdit/$1');
$routes->post('admin/film/update/(:num)', 'Admin::movieUpdate/$1');
$routes->post('admin/film/hapus/(:num)', 'Admin::movieDelete/$1');

// Admin - Jadwal
$routes->get('admin/jadwal', 'Admin::schedules');
$routes->get('admin/jadwal/tambah', 'Admin::scheduleCreate');
$routes->post('admin/jadwal/simpan', 'Admin::scheduleStore');
$routes->get('admin/jadwal/edit/(:num)', 'Admin::scheduleEdit/$1');
$routes->post('admin/jadwal/update/(:num)', 'Admin::scheduleUpdate/$1');
$routes->post('admin/jadwal/hapus/(:num)', 'Admin::scheduleDelete/$1');

// Admin - Booking
$routes->get('admin/booking', 'Admin::bookings');
$routes->get('admin/booking/(:num)', 'Admin::bookingDetail/$1');
$routes->post('admin/booking/status/(:num)', 'Admin::bookingStatus/$1');

// Admin - Pembayaran
$routes->get('admin/pembayaran', 'Admin::payments');
$routes->post('admin/pembayaran/status/(:num)', 'Admin::paymentStatus/$1');

// Admin - User dan laporan
$routes->get('admin/user', 'Admin::users');
$routes->get('admin/laporan', 'Admin::reports');

// API Film
$routes->group('api', static function ($routes) {
    $routes->get('film', 'Api::movies');
    $routes->get('film/(:num)', 'Api::movie/$1');
    $routes->post('film', 'Api::createMovie');
    $routes->put('film/(:num)', 'Api::updateMovie/$1');
    $routes->delete('film/(:num)', 'Api::deleteMovie/$1');
    $routes->get('kategori', 'Api::categories');
});
