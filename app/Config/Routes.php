<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ClientController; 
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\ReportController;

/**
 * @var RouteCollection $routes
 */

// --- AUTHENTICATION ---
$routes->get('/', [AuthController::class, 'login']);
$routes->post('masuk', [AuthController::class, 'login'], ['as' => 'login']);
$routes->get('daftar', [AuthController::class, 'register']);
$routes->post('daftar', [AuthController::class, 'register'], ['as' => 'register']);
$routes->get('logout', [AuthController::class, 'logout'], ['as' => 'logout']);

// Password Reset
$routes->get('lupa-password', [AuthController::class, 'forgotPassword']);
$routes->post('lupa-password', [AuthController::class, 'sendResetLink']);
$routes->get('reset-password/(:segment)', [AuthController::class, 'resetPassword/$1']);
$routes->post('reset-password', [AuthController::class, 'attemptReset']);

// --- ADMIN PANEL ---
$routes->group('admin', ['filter' => 'login'], function ($routes) {
    
    // DASHBOARD
    $routes->get('dashboard', [DashboardController::class, 'index'], ['as' => 'admin.dashboard']);
    $routes->get('dashboard/data', [DashboardController::class, 'data']);

    $routes->get('laporan', 'Admin\ReportController::index');
    $routes->get('laporan/data', 'Admin\ReportController::data'); 
    $routes->get('laporan/export', 'Admin\ReportController::export');

    // ====================================================
    // 1. MANAJEMEN PRODUK 
    // ====================================================
    $routes->get('product', [ProductController::class, 'index']);

    // API Data JSON (Kembali ke 'data', 'trashData', dll)
    $routes->get('product/data', [ProductController::class, 'data']); 
    $routes->get('product/trashData', [ProductController::class, 'trashData']);
    $routes->get('product/trashCategoryData', [ProductController::class, 'trashCategoryData']);

    // CRUD Produk (Kembali ke 'add', 'edit', 'delete')
    $routes->post('product/add', [ProductController::class, 'add']);
    $routes->post('product/edit/(:num)', [ProductController::class, 'edit/$1']);
    $routes->delete('product/delete/(:num)', [ProductController::class, 'delete/$1']);
    
    // Fitur Restore/Force Delete Single (Sesuai snippet awalmu)
    $routes->post('product/restore/(:num)', [ProductController::class, 'restore/$1']);
    $routes->delete('product/forceDelete/(:num)', [ProductController::class, 'forceDelete/$1']);

    // CRUD Kategori
    $routes->post('product/addCategory', [ProductController::class, 'addCategory']);
    $routes->post('product/updateCategory/(:num)', [ProductController::class, 'updateCategory/$1']);
    $routes->delete('product/deleteCategory/(:num)', [ProductController::class, 'deleteCategory/$1']);
    
    // Trash Kategori Single
    $routes->post('product/restoreCategory/(:num)', [ProductController::class, 'restoreCategory/$1']);
    $routes->delete('product/forceDeleteCategory/(:num)', [ProductController::class, 'forceDeleteCategory/$1']);

    // Bulk Actions Produk (Fitur Select All)
    $routes->post('product/restoreMultiple', [ProductController::class, 'restoreMultipleProduct']);
    $routes->delete('product/forceDeleteMultiple', [ProductController::class, 'forceDeleteMultipleProduct']);
    $routes->post('product/restoreMultipleCategory', [ProductController::class, 'restoreMultipleCategory']);
    $routes->delete('product/forceDeleteMultipleCategory', [ProductController::class, 'forceDeleteMultipleCategory']);

    // ====================================================
    // 2. MANAJEMEN CLIENT (GUNAKAN NAMA FUNGSI BARU KITA)
    // ====================================================
    $routes->get('client', [ClientController::class, 'index']);
    
    // Data JSON
    $routes->get('client/data', [ClientController::class, 'getClientData']);
    $routes->get('client/typeData', [ClientController::class, 'getTypeData']);
    $routes->get('client/trashData', [ClientController::class, 'getTrashData']);
    $routes->get('client/trashTypeData', [ClientController::class, 'getTrashTypeData']);

    // CRUD Client
    $routes->post('client/save', [ClientController::class, 'saveClient']);
    $routes->delete('client/delete/(:num)', [ClientController::class, 'deleteClient/$1']);
    
    // CRUD Tipe
    $routes->post('client/saveType', [ClientController::class, 'saveType']);
    $routes->delete('client/deleteType/(:num)', [ClientController::class, 'deleteType/$1']);

    // 1. Ambil data lengkap (Info + Harga + List Produk)
    $routes->get('client/detail/(:num)', 'Admin\ClientController::getDetail/$1');

    // Bulk Actions Client
    $routes->post('client/restoreMultiple', [ClientController::class, 'restoreMultipleClient']);
    $routes->delete('client/forceDeleteMultiple', [ClientController::class, 'forceDeleteMultipleClient']);
    $routes->post('client/restoreMultipleType', [ClientController::class, 'restoreMultipleType']);
    $routes->delete('client/forceDeleteMultipleType', [ClientController::class, 'forceDeleteMultipleType']);

    // ====================================================
    // 3. MENU LAINNYA
    // ====================================================
    $routes->get('order', [OrderController::class, 'index']);
    $routes->get('order/new', [OrderController::class, 'new']);
    $routes->post('order/create', [OrderController::class, 'create']);
    $routes->get('order/invoice/(:num)', [OrderController::class, 'invoice/$1']);
    $routes->get('order/preview/(:num)', [OrderController::class, 'preview/$1']);
    $routes->post('order/delete/(:num)', [OrderController::class, 'delete/$1']);

    $routes->get('order/pdf/(:num)', [OrderController::class, 'downloadPdf/$1']);

    $routes->get('order/edit/(:num)', [OrderController::class, 'edit/$1']);
    $routes->post('order/update/(:num)', [OrderController::class, 'update/$1']); 
    $routes->post('order/lunasSemua', 'Admin\OrderController::lunasSemua');


    $routes->get('laporan', [ReportController::class, 'index']);

    $routes->post('order/updateStatus/(:num)', [OrderController::class, 'updateStatus/$1']);
    $routes->get('order/recapInvoice', 'Admin\OrderController::recapInvoice');

    // approve account
    $routes->get('users/pending', 'Admin\UserController::getPending');
    $routes->post('users/approve/(:num)', 'Admin\UserController::approve/$1');
    $routes->post('users/reject/(:num)', 'Admin\UserController::reject/$1');
});
