<?php

use App\Http\Controllers\BountyController;
use App\Http\Controllers\ProfileController;
use App\Models\Bounty;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BountyController::class, 'dashboard'])->name('dashboard');

    Route::get('/bounties', [BountyController::class, 'index'])->name('bounties.index');
    Route::get('/bounties/buat', [BountyController::class, 'create'])->name('bounties.create');
    Route::post('/bounties', [BountyController::class, 'store'])->name('bounties.store');
    Route::get('/bounties/{bounty}', [BountyController::class, 'show'])->name('bounties.show');

    Route::post('/bounties/{bounty}/tawar', [BountyController::class, 'tawar'])->name('bounties.tawar');
    Route::post('/bounties/{bounty}/pilih/{tawaran}', [BountyController::class, 'pilih'])->name('bounties.pilih');
    Route::post('/bounties/{bounty}/serah', [BountyController::class, 'serah'])->name('bounties.serah');
    Route::post('/bounties/{bounty}/terima', [BountyController::class, 'terima'])->name('bounties.terima');
    Route::post('/bounties/{bounty}/otp', [BountyController::class, 'otp'])->name('bounties.otp');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/bounties', [BountyController::class, 'index'])->name('bounties.index');
    Route::get('/bounties/buat', [BountyController::class, 'create'])->name('bounties.create');
    Route::post('/bounties', [BountyController::class, 'store'])->name('bounties.store');
    Route::get('/bounties/{bounty}', [BountyController::class, 'show'])->name('bounties.show');
});

require __DIR__.'/auth.php';
