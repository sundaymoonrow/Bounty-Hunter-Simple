<?php

namespace App\Http\Controllers;

use App\Models\Bounty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
}