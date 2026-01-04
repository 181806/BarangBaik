<?php

use App\Http\Controllers\BarangBaikController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [BarangBaikController::class, 'landing_page']);

Route::get('/contact', [BarangBaikController::class, 'contact'])->name('contact');

Route::get('/bencana', [BarangBaikController::class, 'bencana'])->name('bencana');

// PROSES DONASI

// bencana
Route::get('/donasi', [BarangBaikController::class, 'pilihBencana'])
    ->name('donasi');

// form donasi
Route::get('/donasi/{id_bencana}/form', [BarangBaikController::class, 'donasiForm'])
    ->name('donasi.form');

Route::post('/donasi/{id_bencana}/barang', [BarangBaikController::class, 'donasiBarang'])
    ->name('donasi.barang');
Route::get('/donasi/donatur', [BarangBaikController::class, 'donasiDonatur'])->name('donasi.donatur');
Route::post('/donasi/simpan', [BarangBaikController::class, 'donasiStore'])->name('donasi.store');

// HISTORY DONASI
Route::get('/donasi/history', [BarangBaikController::class, 'historyDonasi'])->name('donasi.history');

// STATUS DONASI (Donasi Saya) - redirect ke history 
Route::get('/statusDonasi', function () {
    return redirect()->route('donasi.history');
});





// LOGIN DAN REGIST
Route::get('/login', [BarangBaikController::class, 'user'])
    ->name('login');

Route::post('/login', [BarangBaikController::class, 'loginProcess'])
    ->name('login.process');

Route::get('/register', [BarangBaikController::class, 'register'])
    ->name('register');

Route::post('/register', [BarangBaikController::class, 'registerProcess'])
    ->name('register.process');

// LOGOUT
Route::post('/logout', [BarangBaikController::class, 'logout'])->name('logout');

// ADMIN DASHBOARD
Route::get('/admin/dashboard', [BarangBaikController::class, 'adminDashboard'])->name('admin.dashboard');

// USER DASHBOARD
Route::get('/user/dashboard', [BarangBaikController::class, 'userDashboard'])->name('user.dashboard');

// ADMIN DONATION MANAGEMENT
Route::get('/admin/donasi', [BarangBaikController::class, 'adminDonasi'])->name('admin.donasi');
Route::get('/admin/donasi/{id}', [BarangBaikController::class, 'adminDonasiDetail'])->name('admin.donasi.detail');
Route::post('/admin/donasi/{id}/approve', [BarangBaikController::class, 'adminDonasiApprove'])->name('admin.donasi.approve');
Route::post('/admin/donasi/{id}/reject', [BarangBaikController::class, 'adminDonasiReject'])->name('admin.donasi.reject');

// USER PROFILE MANAGEMENT
Route::get('/user/profile', [BarangBaikController::class, 'userProfile'])->name('user.profile');
Route::put('/user/profile', [BarangBaikController::class, 'userProfileUpdate'])->name('user.profile.update');
Route::post('/user/password', [BarangBaikController::class, 'userPasswordUpdate'])->name('user.password.update');

// USER DONATION DETAIL
Route::get('/user/donasi/{id}', [BarangBaikController::class, 'userDonasiDetail'])->name('user.donasi.detail');

// ADMIN PROFILE MANAGEMENT
Route::get('/admin/profile', [BarangBaikController::class, 'adminProfile'])->name('admin.profile');
Route::put('/admin/profile', [BarangBaikController::class, 'adminProfileUpdate'])->name('admin.profile.update');
Route::post('/admin/password', [BarangBaikController::class, 'adminPasswordUpdate'])->name('admin.password.update');

// ADMIN BENCANA MANAGEMENT
Route::get('/admin/bencana', [BarangBaikController::class, 'adminBencana'])->name('admin.bencana');
Route::get('/admin/bencana/create', [BarangBaikController::class, 'adminBencanaCreate'])->name('admin.bencana.create');
Route::post('/admin/bencana', [BarangBaikController::class, 'adminBencanaStore'])->name('admin.bencana.store');
Route::get('/admin/bencana/{id}/edit', [BarangBaikController::class, 'adminBencanaEdit'])->name('admin.bencana.edit');
Route::put('/admin/bencana/{id}', [BarangBaikController::class, 'adminBencanaUpdate'])->name('admin.bencana.update');
Route::delete('/admin/bencana/{id}', [BarangBaikController::class, 'adminBencanaDelete'])->name('admin.bencana.delete');



// ADMIN - PRODUK
Route::get('/admin/produk_admin', [BarangBaikController::class, 'produk_admin']);
Route::post('/admin/produk_store', [BarangBaikController::class, 'store'])->name('produk_store');
Route::get('/admin/tambah', [BarangBaikController::class, 'tambah']);
Route::get('/admin/produk/{id}/edit', [BarangBaikController::class, 'edit'])->name('admin.produk.edit');
Route::put('/admin/produk/{id}', [BarangBaikController::class, 'update'])->name('admin.produk.update');
Route::delete('/admin/produk/{id}', [BarangBaikController::class, 'destroy'])->name('admin.produk.delete');

Route::get('/admin/update', [BarangBaikController::class, 'update']);

Route::get('/admin/edit', [BarangBaikController::class, 'edit']);

// Route::get('/user', function(){
//     return view('user');
// });


// Route::get('/main', function(){
//     return view('tugasBesar.main');
// });


// Route::get('/register', function () {
//     return view('tugasBesar.register');
// });

// Route::post('/register', [AuthController::class, 'register']);

// // route::get('/produk', [ProdukController::class,'index']);


// route::get('/user',[BarangBaikController::class,'user']);

// Route::get('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Route::get('/register', [AuthController::class, 'register'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.process');



// Route::post('/donasi/{id_bencana}', [BarangBaikController::class, 'storeDonasi']);
