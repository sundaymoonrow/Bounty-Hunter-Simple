<?php

namespace App\Http\Controllers;

use App\Models\Bounty;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function users()
    {
        $belumDisetujui = User::whereNull('approved_at')
            ->where('role', '!=', 'admin')
            ->latest()
            ->get();

        return view('admin.users', compact('belumDisetujui'));
    }

    public function setujui(User $user)
    {
        $user->update(['approved_at' => now()]);

        return back()->with('sukses', $user->name.' sudah disetujui.');
    }

    public function sengketa()
    {
        $bounties = Bounty::with(['pembuat', 'pengerja'])
            ->where('status', 'sengketa')
            ->latest()
            ->get();

        return view('admin.sengketa', compact('bounties'));
    }

    public function putuskan(Request $request, Bounty $bounty)
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:selesai,dibatalkan,terbuka'],
        ]);

        abort_unless($bounty->status === 'sengketa', 422, 'Bounty ini tidak sedang sengketa.');
        abort_unless($bounty->bisaPindah($data['keputusan']), 422, 'Keputusan tidak valid.');

        DB::transaction(function () use ($bounty, $data) {
            if ($data['keputusan'] === 'terbuka') {
                $bounty->tawaran()->where('status', 'diterima')->update(['status' => 'ditolak']);
                $bounty->pengerja_id = null;
                $bounty->harga_deal = null;
                $bounty->hasil_link = null;
                $bounty->hasil_catatan = null;
                if ($bounty->hasil_file) {
                    Storage::disk('local')->delete($bounty->hasil_file);
                }
                $bounty->hasil_file = null;
                $bounty->hasil_file_nama = null;
                $bounty->otp_berlaku_sampai = null;
                $bounty->otp_salah = 0;
            }

            $bounty->kode_otp = null;
            $bounty->pindahStatus($data['keputusan']);
        });

        return back()->with('sukses', 'Keputusan disimpan.');
    }

    public function pengguna()
    {
        $pengguna = User::orderBy('role')->orderBy('name')->get();

        return view('admin.pengguna', compact('pengguna'));
    }

    public function tangguhkan(User $user)
    {
        abort_if($user->id === Auth::id(), 422, 'Kamu tidak bisa menangguhkan akunmu sendiri.');
        abort_unless($user->role === 'member', 422, 'Admin hanya bisa menangguhkan member.');

        $user->update(['status_akun' => 'ditangguhkan']);

        return back()->with('sukses', $user->name.' ditangguhkan.');
    }

    public function aktifkan(User $user)
    {
        abort_unless($user->role === 'member', 422, 'Admin hanya bisa mengaktifkan member.');

        $user->update(['status_akun' => 'aktif']);

        return back()->with('sukses', $user->name.' diaktifkan kembali.');
    }

    public function jadikanAdmin(User $user)
    {
        abort_unless($user->role === 'member', 422, 'Hanya member yang bisa dijadikan admin.');
        abort_unless($user->approved_at !== null, 422, 'Setujui akun ini terlebih dahulu sebelum dijadikan admin.');
 

        $user->update(['role' => 'admin']);

        return back()->with('sukses', $user->name.' sekarang admin.');
    }

    public function laporan()
    {
        $laporan = Laporan::with(['pelapor', 'bounty.pembuat', 'bounty.pengerja'])->latest()->get();

        return view('admin.laporan', compact('laporan'));
    }

    public function laporanSelesai(Laporan $laporan)
    {
        $laporan->update(['status' => 'selesai']);

        return back()->with('sukses', 'Laporan ditandai selesai.');
    }
}