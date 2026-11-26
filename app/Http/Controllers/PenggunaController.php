<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function show(User $user) 
    {
        $ulasan = $user->ulasanDiterima()->with('dari')->latest()->get();
        $jumlah = $ulasan->count();
        $rata = $jumlah < 3
            ? 'Baru'
            : number_format($ulasan->avg('bintang'), 1, ',', '.',);
        
        return view('pengguna.show', compact('user', 'ulasan', 'jumlah', 'rata'));
    }
}
