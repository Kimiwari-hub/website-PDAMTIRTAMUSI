<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PemimpinController;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/login');
});

// Halaman Dashboard Utama (Mendeteksi Admin / Pemimpin / Customer)
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if (Auth::user()->role === 'pemimpin') {
        return redirect()->route('pemimpin.dashboard');
    }
    
    $riwayat = Pengajuan::where('user_id', Auth::id())->latest()->get();
    return view('dashboard', compact('riwayat'));
})->middleware(['auth', 'verified'])->name('dashboard');
// Jalur Customer
Route::middleware('auth')->group(function () {
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::post('/pengajuan/{id}/update', [PengajuanController::class, 'update'])->name('pengajuan.update');
    
    // Rute untuk mendapatkan QRIS Midtrans
    Route::post('/pengajuan/{id}/get-snap-token', [PengajuanController::class, 'getSnapToken']);
    // Rute untuk mengunggah screenshot (Manual)
    Route::post('/pengajuan/{id}/bayar', [PengajuanController::class, 'uploadPembayaran'])->name('pengajuan.bayar');
});

// Jalur Khusus Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/pengajuan/{id}', [AdminController::class, 'updateStatus'])->name('admin.pengajuan.update');
    Route::delete('/admin/pengajuan/{id}', [AdminController::class, 'destroy'])->name('admin.pengajuan.destroy'); // <--- Route Hapus
});

// Jalur Khusus Pemimpin
Route::middleware('auth')->group(function () {
    Route::get('/pemimpin/dashboard', [PemimpinController::class, 'index'])->name('pemimpin.dashboard');
});

// Route bawaan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';