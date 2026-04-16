<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransaksiController;

// Import Model
use App\Models\Pelanggan;
use App\Models\Member;
use App\Models\Transaksi;

Route::get('/', function () {
    return view('welcome');
});

// --- ROUTE DASHBOARD (LOGIKA DATA) ---
Route::get('/dashboard', function () {
    // 1. Statistik Utama
    $total_pelanggan = Pelanggan::count();
    $total_member    = Member::count();
    
    // 2. Pendapatan: Menghitung SEMUA isi kolom total_bayar tanpa filter status
    $pendapatan = Transaksi::sum('total_bayar'); 

    // 3. Monitoring Status Laundry
    $status_baru    = Transaksi::where('status_laundry', 'Baru')->count();
    $status_proses  = Transaksi::where('status_laundry', 'Proses')->count();
    $status_selesai = Transaksi::where('status_laundry', 'Selesai')->count();

    // 4. Ambil 5 Transaksi Terakhir
    $transaksi_baru = Transaksi::with('pelanggan')->latest()->take(5)->get();

    return view('dashboard', compact(
        'total_pelanggan', 'total_member', 'pendapatan', 
        'status_baru', 'status_proses', 'status_selesai', 'transaksi_baru'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- ROUTE RESOURCE ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/transaksi/cetak-pdf', [TransaksiController::class, 'cetakPdf'])->name('transaksi.cetak-pdf');
    
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('service', ServiceController::class);
    Route::resource('member', MemberController::class);
    Route::resource('transaksi', TransaksiController::class);
});

require __DIR__.'/auth.php';