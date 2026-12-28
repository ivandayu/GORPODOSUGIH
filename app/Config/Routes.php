<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');
$routes->post('logout', 'Auth::logout');

// Grup khusus Penyewa
$routes->group('penyewa', ['filter' => 'auth:penyewa'], static function ($routes) {
    $routes->get('/', 'Penyewa::jadwal');
    $routes->get('jadwal', 'Penyewa::jadwal');
    $routes->post('pesan', 'Penyewa::pesan');
    $routes->get('pembayaran/(:segment)', 'Penyewa::pembayaran/$1');
    $routes->post('pembayaran/(:segment)', 'Penyewa::simpanPembayaran/$1');
    $routes->get('riwayat', 'Penyewa::riwayat');
    $routes->get('bukti/(:segment)', 'Penyewa::bukti/$1');
});

// Grup khusus Pengelola
$routes->group('pengelola', ['filter' => 'auth:pengelola'], static function ($routes) {
    $routes->get('/', 'Pengelola::dashboard');
    $routes->get('dashboard', 'Pengelola::dashboard');

    // Data Lapangan (hanya ubah)
    $routes->get('lapangan', 'Pengelola::lapangan');
    $routes->post('lapangan/update/(:segment)', 'Pengelola::updateLapangan/$1');

    // Kelola Jadwal (CRUD penuh)
    $routes->get('jadwal', 'Pengelola::jadwal');
    $routes->post('jadwal/simpan', 'Pengelola::saveJadwal');
    $routes->post('jadwal/update/(:segment)', 'Pengelola::updateJadwal/$1');
    $routes->post('jadwal/hapus/(:segment)', 'Pengelola::deleteJadwal/$1');

    // Data Pemesanan + pembatalan manual oleh Pengelola
    $routes->get('pemesanan', 'Pengelola::pemesanan');
    $routes->post('pemesanan/batal/(:segment)', 'Pengelola::batalkan/$1');

    // Validasi Pembayaran
    $routes->get('validasi', 'Pengelola::validasi');
    $routes->post('validasi/(:segment)', 'Pengelola::prosesValidasi/$1');
    $routes->get('bukti/(:segment)', 'Pengelola::lihatBukti/$1');

    // Laporan Transaksi
    $routes->get('laporan', 'Pengelola::laporan');
});
