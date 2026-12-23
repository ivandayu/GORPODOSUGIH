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
$routes->post('logout', 'Auth::logout');

// Grup khusus Penyewa
$routes->group('penyewa', ['filter' => 'auth:penyewa'], static function ($routes) {
    $routes->get('jadwal', 'Penyewa::jadwal');
    $routes->post('pesan', 'Penyewa::pesan');
    $routes->get('pembayaran/(:segment)', 'Penyewa::pembayaran/$1');
    $routes->post('pembayaran/(:segment)', 'Penyewa::simpanPembayaran/$1');
    $routes->get('riwayat', 'Penyewa::riwayat');
    $routes->get('bukti/(:segment)', 'Penyewa::bukti/$1');
});

// Grup khusus Pengelola
$routes->group('pengelola', ['filter' => 'auth:pengelola'], static function ($routes) {
    $routes->get('dashboard', 'Pengelola::dashboard');

    // Data Lapangan (hanya ubah)
    $routes->get('lapangan', 'Pengelola::lapangan');
    $routes->post('lapangan/update/(:segment)', 'Pengelola::updateLapangan/$1');

    // Kelola Jadwal (CRUD penuh)
    $routes->get('jadwal', 'Pengelola::jadwal');
    $routes->post('jadwal/simpan', 'Pengelola::saveJadwal');
    $routes->post('jadwal/update/(:segment)', 'Pengelola::updateJadwal/$1');
    $routes->post('jadwal/hapus/(:segment)', 'Pengelola::deleteJadwal/$1');

    // Placeholder tahap berikutnya
    $routes->get('pemesanan', static function () {
        return 'Halaman Data Pemesanan sedang disiapkan. <a href="' . site_url('pengelola/dashboard') . '">Kembali ke Dashboard</a>';
    });
    $routes->get('validasi', static function () {
        return 'Halaman Validasi Pembayaran sedang disiapkan. <a href="' . site_url('pengelola/dashboard') . '">Kembali ke Dashboard</a>';
    });
    $routes->get('laporan', static function () {
        return 'Halaman Laporan Transaksi sedang disiapkan. <a href="' . site_url('pengelola/dashboard') . '">Kembali ke Dashboard</a>';
    });
});