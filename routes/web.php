<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Halaman login custom
Route::get('login', [AuthController::class,'showLoginForm'])->name('login');
Route::post('login', [AuthController::class,'login'])->name('login.post');
Route::post('logout', [AuthController::class,'logout'])->name('logout');

// Semua route berikut butuh login
Route::middleware('auth')->group(function () {
    Route::get('/', [BarangController::class,'dashboard'])->name('dashboard');

    // Produk
    Route::resource('barang', BarangController::class);

    // Transaksi (simpan transaksi sederhana)
Route::get('transaksi', [TransaksiController::class,'index'])->name('transaksi.index');
Route::post('transaksi/simpan', [TransaksiController::class,'store'])->name('transaksi.simpan');

    // Kelola pengguna (opsional) -> bisa pake resource UserController kalau mau
});



Route::middleware('auth')->group(function () {
    Route::put('/user/update-profile', [ProfileController::class, 'update'])->name('user.updateProfile');
});


?>