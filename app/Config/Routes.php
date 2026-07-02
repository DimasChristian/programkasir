<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// ===================== REGISTER =====================
$routes->get('/register', 'Register::index');
$routes->post('/register/proses', 'Register::proses');

// ===================== LOGIN & LOGOUT =====================
$routes->get('/login', 'Login::index');
$routes->post('/login/proses', 'Login::proses');
$routes->get('/logout', 'Login::logout');

// ===================== DASHBOARD ADMIN =====================
$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    

    // Data Kasir
    $routes->get('kasir', 'Admin::kasir');
    $routes->get('laporan', 'Admin::laporan');
    $routes->get('kasir/approve/(:num)', 'Admin::approve/$1');
    $routes->get('kasir/delete/(:num)', 'Admin::deleteKasir/$1');

    // Jenis Produk
    $routes->get('jenis', 'Admin::jenisProduk');
    $routes->get('jenis/tambah', 'Admin::tambahJenis');
    $routes->post('jenis/simpan', 'Admin::simpanJenis');
    $routes->get('jenis/edit/(:num)', 'Admin::editJenis/$1');
    $routes->post('jenis/update/(:num)', 'Admin::updateJenis/$1');
    $routes->get('jenis/delete/(:num)', 'Admin::deleteJenis/$1');

    // Restock
    $routes->get('restock', 'Admin::restock');
    $routes->get('restock/tambah', 'Admin::tambahRestock');
    $routes->post('restock/simpan', 'Admin::simpanRestock');

    // Tambah Supplier
    $routes->post('restock/simpansupplier', 'Admin::simpanSupplier');

    // Profit per Barang
    $routes->get('profit', 'Admin::profitBarang');


    // Produk
    $routes->get('produk', 'Admin::produk');
    $routes->get('produk/search', 'Admin::searchProduk');
});

// ===================== DASHBOARD KASIR =====================
$routes->group('kasir', function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // Transaksi
    $routes->get('transaksi', 'Kasir::transaksi');
    $routes->post('getProduk', 'Kasir::getProduk');
    $routes->post('getProdukByKode', 'Kasir::getProdukByKode');
    $routes->post('simpanTransaksi', 'Kasir::simpanTransaksi');
    $routes->get('transaksi/hapus/(:num)', 'Kasir::hapus/$1');
    $routes->get('cetak/(:num)', 'Kasir::cetakStruk/$1');


    // Riwayat
    $routes->get('riwayat', 'Kasir::riwayatTransaksi');
    $routes->get('riwayat/detail/(:num)', 'Kasir::detailTransaksi/$1');

    // Profil & Update Password
    $routes->get('profil', 'Kasir::profil');
    $routes->post('updatePassword', 'Kasir::updatePassword');

    // Logout
    $routes->get('logout', 'Login::logout');
});

// ===================== API UNTUK APLIKASI MOBILE =====================
$routes->group('api', ['filter' => 'cors'], function ($routes) {

    // ---------- Publik (tidak perlu token) ----------
    $routes->post('login', 'Api\AuthController::login');

    // ---------- Wajib login (pakai JWT) ----------
    $routes->group('', ['filter' => 'jwt'], function ($routes) {
        $routes->post('logout', 'Api\AuthController::logout');
        $routes->get('profil', 'Api\AuthController::profil');

        // Produk
        $routes->get('produk', 'Api\ProdukController::index');
        $routes->get('produk/search', 'Api\ProdukController::search');
        $routes->get('produk/kode/(:segment)', 'Api\ProdukController::byKode/$1');

        // Transaksi
        $routes->get('transaksi', 'Api\TransaksiController::index');
        $routes->get('transaksi/(:num)', 'Api\TransaksiController::show/$1');
        $routes->post('transaksi', 'Api\TransaksiController::store');
    });
});
