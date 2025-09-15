<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AksesController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');

Route::get('masuk',[AuthController::class, 'masuk'])->name('masuk');

Route::get('register',[AuthController::class, 'register'])->name('register');

Route::get('profil',[ProfilController::class, 'profil'])->name('profil');

Route::get('akses',[AksesController::class, 'akses'])->name('akses');
Route::get('akses/create',[AksesController::class, 'create'])->name('akses.create');
Route::post('akses/store',[AksesController::class, 'store'])->name('akses.store');

Route::get('pengguna',[PenggunaController::class, 'pengguna'])->name('pengguna');

Route::get('kategori',[KategoriController::class, 'kategori'])->name('kategori');

Route::get('layanan',[LayananController::class, 'layanan'])->name('layanan');

Route::get('laporan',[LaporanController::class, 'laporan'])->name('laporan');

Route::get('buku',[BukuController::class, 'buku'])->name('buku');

Route::get('menu',[MenuController::class, 'menu'])->name('menu');

Route::get('role',[RoleController::class, 'role'])->name('role');