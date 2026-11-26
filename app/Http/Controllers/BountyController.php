<?php

namespace App\Http\Controllers;

use App\Models\Bounty;
use App\Models\Ulasan;
use App\Models\Tawaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BountyController extends Controller
{
    private const KATEGORI = [
        'Desain grafis',
        'Edit video',
        'Foto dan dokumentasi',
        'Ketik dan rapikan dokumen',
        'Bantuan teknis ekskul',
        'Les dan bimbingan',
    ];

    private const KATA_TERLARANG = ['joki', 'kerjakan tugas', 'contek', 'ujian'];

    public function index()
    {
        $bounties = Bounty::with(['pembuat', 'tawaran'])
            ->where('status', 'terbuka')
            ->latest()
            ->get();

        $selesai = Bounty::where('status', 'selesai')->count();
        $anggota = User::count();

        return view('bounty.index', compact('bounties', 'selesai', 'anggota'));
    }

    public function create()
    {
        return view('bounty.create', ['kategori' => self::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:120'],
            'deskripsi' => ['required', 'min:20'],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'budget' => ['required', 'integer', 'min:1000', 'max:100000'],
            'tenggat' => ['required', 'date', 'after:today'],
        ]);

        $teks = strtolower($data['judul'].' '.$data['deskripsi']);
        foreach (self::KATA_TERLARANG as $kata) {
            if (str_contains($teks, $kata)) {
                return back()
                    ->withErrors(['judul' => 'Bounty melanggar aturan kategori.'])
                    ->withInput();
            }
        }

        $bounty = Bounty::create([
            'pembuat_id' => Auth::id(),
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kategori' => $data['kategori'],
            'budget' => $data['budget'],
            'tenggat' => $data['tenggat'],
            'status' => 'terbuka',
        ]);

        return redirect()->route('bounties.show', $bounty);
    }

    public function show(Bounty $bounty)
    {
        $bounty->load(['pembuat', 'pengerja', 'tawaran.penawar']);

        return view('bounty.show', compact('bounty'));
    }

    public function tawar(Request $request, Bounty $bounty)
    {
        abort_if($bounty->pembuat_id === Auth::id(), 403, 'Tidak bisa menawar bounty sendiri.');
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty ini sudah tidak menerima tawaran.');
        abort_unless($tawaran->status === 'menunggu', 422, 'Tawaran ini sudah tidak bisa dipilih.');

        $data = $request->validate([
            'harga' => ['required', 'integer', 'min:1000', 'max:'.$bounty->budget],
            'lama_hari' => ['required', 'integer', 'between:1,30'],
            'catatan' => ['required', 'min:10'],
        ]);

        $sudahPunya = $bounty->tawaran()
            ->where('penawar_id', Auth::id())
            ->where('status', 'menunggu')
            ->exists();
        if($sudahPunya) {
            return back()
                ->withErrors(['harga' => 'Kamu sudah punya tawaran yang menunggu di bounty ini.'])
                ->withInput();
        }

        $bounty->tawaran()->create($data + [
            'penawar_id' => Auth::id(),
            'status' => 'menunggu',
        ]);

        return back()->with('sukses', 'Tawaran terkirim.');
    }

    public function pilih(Bounty $bounty, Tawaran $tawaran)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($tawaran->bounty_id === $bounty->id, 404);
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty ini sudah punya pengerja.');

        DB::transaction(function () use ($bounty, $tawaran) {
            $tawaran->update(['status' => 'diterima']);
            $bounty->tawaran()
                ->where('id', '!=', $tawaran->id)
                ->update(['status' => 'ditolak']);

            $bounty->pengerja_id = $tawaran->penawar_id;
            $bounty->harga_deal = $tawaran->harga;
            $bounty->pindahStatus('dikerjakan');
        });

        return back()->with('sukses', 'Pengerja dipilih.');
    }

    public function serah(Request $request, Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pengerja_id, 403);
        abort_unless($bounty->status === 'dikerjakan', 422, 'Hasil hanya bisa diserahkan saat bounty dikerjakan.');
        abort_unless($bounty->status === 'diserahkan', 422, 'Hasil belum diserahkan.');

        $data = $request->validate([
            'hasil_link' => ['nullable', 'url'],
            'hasil_catatan' => ['required', 'min:10'],
        ]);

        $bounty->fill($data);
        $bounty->pindahStatus('diserahkan');

        return back()->with('sukses', 'Hasil terkirim. Tunggu pembuat memeriksa.');
    }

    public function terima(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);

        $bounty->kode_otp = (string) random_int(100000, 999999);
        $bounty->otp_berlaku_sampai = now()->addHours(48);
        $bounty->otp_salah = 0;
        $bounty->pindahStatus('menunggu_otp');

        return back()->with('sukses', 'Kode OTP dibuat. Berikan ke pengerja setelah pembayaran.');
    }

    public function otp(Request $request, Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pengerja_id, 403);
        abort_unless($bounty->status === 'menunggu_otp', 422);

        $request->validate(['otp' => ['required', 'digits:6']]);

        if ($bounty->otp_salah >= 5) {
            return back()->withErrors(['otp' => 'Terkunci. Hubungi admin.']);
        }

        if (now()->gt($bounty->otp_berlaku_sampai)) {
            return back()->withErrors(['otp' => 'OTP sudah kedaluwarsa.']);
        }

        if (! hash_equals((string) $bounty->kode_otp, $request->otp)) {
            $bounty->otp_salah++;
            $bounty->save();
            $sisa = 5 - $bounty->otp_salah;

            return back()->withErrors(['otp' => "OTP salah. Sisa percobaan: {$sisa}"]);
        }

        $bounty->kode_otp = null;
        $bounty->pindahStatus('selesai');

        return redirect()->route('bounties.show', $bounty)->with('sukses', 'Bounty selesai.');
    }

    public function batal(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'terbuka', 422, 'Hanya bounty terbuka yang bisa dibatalkan.');

        $bounty->pindahStatus('dibatalkan');

        return back()->with('sukses', 'Bounty dibatalkan.');
    }

    public function bukaUlang(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'dikerjakan', 422, 'Hanya bounty yang sedang dikerjakan yang bisa dibuka ulang.');
        abort_unless(now()->startOfDay()->gt($bounty->tenggat), 422, 'Tenggat belum lewat.');

        DB::transaction(function () use ($bounty) {
            $bounty->tawaran()->where('status', 'diterima')->update(['status' => 'ditolak']);
            $bounty->pengerja_id = null;
            $bounty->harga_deal = null;
            $bounty->pindahStatus('terbuka');
        });

        return back()->with('sukses', 'Bounty dibuka ulang. Pengerja sebelumnya dilepas.');
    }

    public function sengketa(Request $request, Bounty $bounty)
    {
        abort_unless(in_array(Auth::id(), [$bounty->pembuat_id, $bounty->pengerja_id], true), 403);
        abort_unless($bounty->bisaPindah('sengketa'), 422, 'Sengketa tidak bisa diajukan pada status ini.');

        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan sengketa wajib diisi.',
            'alasan.min' => 'Alasan minimal 10 karakter.',
        ]);

        $bounty->alasan_sengketa = $data['alasan'];
        $bounty->pindahStatus('sengketa');

        return back()->with('sukses', 'Sengketa diajukan. Admin akan meninjau.');
    }

    public function ulasan(Request $request, Bounty $bounty)
    {
        abort_unless($bounty->status === 'selesai', 422, 'Ulasan hanya bisa diberikan setelah bounty selesai.');
        abort_unless(in_array(Auth::id(), [$bounty->pembuat_id, $bounty->pengerja_id], true), 403);

        if ($bounty->ulasan()->where('dari_id', Auth::id())->exists()) {
            return back()->withErrors(['bintang' => 'Kamu sudah memberi ulasan untuk bounty ini.']);
        }

        $data = $request->validate([
            'bintang' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ]);

        $untuk = Auth::id() === $bounty->pembuat_id ? $bounty->pengerja_id : $bounty->pembuat_id;

        Ulasan::create($data + [
            'bounty_id' => $bounty->id,
            'dari_id' => Auth::id(),
            'untuk_id' => $untuk,
        ]);

        return back()->with('sukses', 'Ulasan tersimpan. Terima kasih.');
    }

    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $dibuat = Auth::user()->bountyDibuat()->with('tawaran')->latest()->get();
        $dikerjakan = Auth::user()->bountyDikerjakan()->latest()->get();
        

        return view('dashboard', compact('dibuat', 'dikerjakan'));
    }
}