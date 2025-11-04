<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Frontend\AuthController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Halaman utama frontend
    return view('index');
})->name('frontend.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('frontend.login');
Route::post('/login', [AuthController::class, 'login'])->name('frontend.login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('frontend.logout');
Route::post('/register', [AuthController::class, 'register'])->name('frontend.register');

/*
|--------------------------------------------------------------------------
| BACKEND ROUTES (/admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('backend.login');
    });

    Route::get('/login', [LoginController::class, 'loginBackend'])->name('backend.login');
    Route::post('/login', [LoginController::class, 'authenticateBackend'])->name('backend.login.post');
    Route::post('/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda');

        Route::resource('/user', UserController::class, ['as' => 'backend']);
        Route::resource('/customer', CustomerController::class, ['as' => 'backend']);
        Route::resource('/kategori', KategoriController::class, ['as' => 'backend']);
        Route::resource('/produk', ProdukController::class, ['as' => 'backend']);

        // Foto Produk
        Route::post('/foto-produk/store', [ProdukController::class, 'storeFoto'])->name('backend.foto_produk.store');
        Route::delete('/foto-produk/{id}', [ProdukController::class, 'destroyFoto'])->name('backend.foto_produk.destroy');

        // Laporan User
        Route::get('/laporan/formuser', [UserController::class, 'formUser'])->name('backend.laporan.formuser');
        Route::post('/laporan/cetakuser', [UserController::class, 'cetakUser'])->name('backend.laporan.cetakuser');

        // Laporan Produk
        Route::get('/laporan/formproduk', [ProdukController::class, 'formProduk'])->name('backend.laporan.formproduk');
        Route::post('/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])->name('backend.laporan.cetakproduk');
    });
});
