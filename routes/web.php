<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BountyController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        return Auth::check() ? redirect()->route('bounties.index') : view('welcome');
});

Route::middleware('auth')->get('/menunggu', function () {
    $user = auth()->user();

    if ($user->status_akun === 'ditangguhkan') {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['email' => 'Akunmu ditangguhkan. Hubungi admin sekolah.']);
    }

    if ($user->approved_at !== null || $user->role === 'admin') {
        return redirect()->route('bounties.index');
    }

    return view('bounty.menunggu');
})->name('menunggu');
    
Route::view('/cara-kerja', 'cara-kerja')->middleware(['auth', 'disetujui'])->name('cara-kerja');

Route::middleware(['auth', 'disetujui'])->group(function () {
    Route::get('/dashboard', [BountyController::class, 'dashboard'])->name('dashboard');

    Route::get('/bounties', [BountyController::class, 'index'])->name('bounties.index');
    Route::get('/bounties/buat', [BountyController::class, 'create'])->name('bounties.create');
    Route::post('/bounties', [BountyController::class, 'store'])->name('bounties.store');
    Route::get('/bounties/{bounty}', [BountyController::class, 'show'])->name('bounties.show');
    Route::get('/bounties/{bounty}/edit', [BountyController::class, 'edit'])->name('bounties.edit');
    Route::patch('/bounties/{bounty}', [BountyController::class, 'update'])->name('bounties.update');
    Route::delete('/bounties/{bounty}', [BountyController::class, 'destroy'])->name('bounties.destroy');
    Route::patch('/bounties/{bounty}/tawaran/{tawaran}', [BountyController::class, 'updateTawaran'])->name('bounties.tawaran.update');
    Route::get('/bounties/{bounty}/hasil', [BountyController::class, 'hasil'])->name('bounties.hasil');

    Route::post('/bounties/{bounty}/tawar', [BountyController::class, 'tawar'])->name('bounties.tawar');
    Route::post('/bounties/{bounty}/pilih/{tawaran}', [BountyController::class, 'pilih'])->name('bounties.pilih');
    Route::post('/bounties/{bounty}/tawaran/{tawaran}/tarik', [BountyController::class, 'tarik'])->name('bounties.tarik');
    Route::post('/bounties/{bounty}/serah', [BountyController::class, 'serah'])->name('bounties.serah');
    Route::post('/bounties/{bounty}/terima', [BountyController::class, 'terima'])->name('bounties.terima');
    Route::post('/bounties/{bounty}/otp', [BountyController::class, 'otp'])->name('bounties.otp');
    Route::post('/bounties/{bounty}/otp-ulang', [BountyController::class, 'buatUlangOtp'])->name('bounties.otp_ulang');
    Route::post('/bounties/{bounty}/batal', [BountyController::class, 'batal'])->name('bounties.batal');
    Route::post('/bounties/{bounty}/buka-ulang', [BountyController::class, 'bukaUlang'])->name('bounties.buka_ulang');
    Route::post('/bounties/{bounty}/sengketa', [BountyController::class, 'sengketa'])->name('bounties.sengketa');
    Route::post('/bounties/{bounty}/ulasan', [BountyController::class, 'ulasan'])->name('bounties.ulasan');

    Route::post('/bounties/{bounty}/bukti', [BountyController::class, 'buktiUpload'])->name('bounties.bukti_upload');
    Route::get('/bounties/{bounty}/bukti', [BountyController::class, 'bukti'])->name('bounties.bukti');
    Route::post('/bounties/{bounty}/lapor', [BountyController::class, 'lapor'])->name('bounties.lapor');

    Route::get('/pengguna/{user}', [PenggunaController::class, 'show'])->name('pengguna.show');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/{id}', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca_semua');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'disetujui', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/sengketa', [AdminController::class, 'sengketa'])->name('sengketa');
    Route::post('/sengketa/{bounty}', [AdminController::class, 'putuskan'])->name('putuskan');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna');
    Route::post('/pengguna/{user}/tangguhkan', [AdminController::class, 'tangguhkan'])->name('tangguhkan');
    Route::post('/pengguna/{user}/aktifkan', [AdminController::class, 'aktifkan'])->name('aktifkan');
    Route::post('/pengguna/{user}/jadikan-admin', [AdminController::class, 'jadikanAdmin'])->name('jadikan_admin');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::post('/laporan/{laporan}/selesai', [AdminController::class, 'laporanSelesai'])->name('laporan.selesai');
    Route::post('/users/{user}/setujui', [AdminController::class, 'setujui'])->name('setujui');
});

require __DIR__.'/auth.php';