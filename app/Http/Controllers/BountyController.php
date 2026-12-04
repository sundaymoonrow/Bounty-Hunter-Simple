<?php

namespace App\Http\Controllers;

use App\Models\Bounty;
use App\Models\Ulasan;
use App\Models\Tawaran;
use App\Models\Laporan;
use App\Support\Jejak;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
    'Lainnya',
];

private const KATEGORI_SINGKAT = [
    'Desain grafis' => 'Desain grafis',
    'Edit video' => 'Edit video',
    'Foto dan dokumentasi' => 'Foto & dokumentasi',
    'Ketik dan rapikan dokumen' => 'Ketik dokumen',
    'Bantuan teknis ekskul' => 'Bantuan teknis',
    'Les dan bimbingan' => 'Les',
    'Lainnya' => 'Lainnya',
];

    private const KATA_TERLARANG = ['joki', 'kerjakan tugas', 'contek', 'ujian'];

    public function index(Request $request)
    {
        Bounty::kedaluwarsakanYangLewat();

        $tampil = $request->query('tampil') === 'selesai' ? 'selesai' : 'tersedia';
        $statusDaftar = $tampil === 'selesai' ? 'selesai' : 'terbuka';
        $kolomUrut = $tampil === 'selesai' ? 'updated_at' : 'created_at';

        $kategoriAktif = $request->query('kategori');
        $kategoriAktif = in_array($kategoriAktif, self::KATEGORI, true) ? $kategoriAktif : null;

        $q = trim((string) $request->query('q', ''));
        $urut = in_array($request->query('urut'), ['terbaru', 'budget', 'tenggat'], true)
            ? $request->query('urut')
            : 'terbaru';
        $like = '%'.addcslashes($q, '%_\\').'%';

        $bounties = Bounty::with(['pembuat', 'tawaran'])
            ->where('status', $statusDaftar)
            ->when($kategoriAktif, fn ($query) => $query->where('kategori', $kategoriAktif))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($like) {
                $w->where('judul', 'like', $like)
                    ->orWhere('deskripsi', 'like', $like)
                    ->orWhere('kriteria', 'like', $like);
            }))
            ->when($urut === 'budget', fn ($query) => $query->orderByDesc('budget'))
            ->when($urut === 'tenggat', fn ($query) => $query->orderBy('tenggat'))
            ->when($urut === 'terbaru', fn ($query) => $query->orderByDesc($kolomUrut))
            ->get();

        return view('bounty.index', [
            'bounties' => $bounties,
            'tampil' => $tampil,
            'kategori' => self::KATEGORI,
            'kategoriChip' => self::KATEGORI_SINGKAT,
            'kategoriAktif' => $kategoriAktif,
            'q' => $q,
            'urut' => $urut,
            'terbuka' => Bounty::where('status', 'terbuka')->count(),
            'selesai' => Bounty::where('status', 'selesai')->count(),
            'anggota' => User::count(),
            'budgetTerendah' => Bounty::where('status', 'terbuka')->min('budget'),
        ]);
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
            'kriteria' => ['nullable', 'max:500'],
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
            'kriteria' => $data['kriteria'] ?? null,
            'kategori' => $data['kategori'],
            'budget' => $data['budget'],
            'tenggat' => $data['tenggat'],
            'status' => 'terbuka',
        ]);

        return redirect()->route('bounties.show', $bounty);
    }

    public function show(Bounty $bounty)
    {
        Bounty::kedaluwarsakanYangLewat();
        $bounty->refresh();
        $bounty->load(['pembuat', 'pengerja', 'tawaran.penawar']);

        // Pembuat membuka halaman: tawaran yang tadinya baru ditandai sudah dilihat.
        $tawaranBaru = [];
        if (Auth::id() === $bounty->pembuat_id) {
            $tawaranBaru = $bounty->tawaran()->whereNull('dilihat_at')->pluck('id')->all();
            $bounty->tawaran()->whereNull('dilihat_at')->update(['dilihat_at' => now()]);
        }

        return view('bounty.show', compact('bounty', 'tawaranBaru'));
    }

    private function maksimalLamaHari(Bounty $bounty): int
    {
        $sisa = (int) now()->startOfDay()->diffInDays($bounty->tenggat, false);

        abort_if($sisa < 1, 422, 'Tenggat bounty ini sudah terlalu dekat untuk menerima tawaran.');

        return min(30, $sisa);
    }

    public function tawar(Request $request, Bounty $bounty)
    {
        abort_if($bounty->pembuat_id === Auth::id(), 403, 'Tidak bisa menawar bounty sendiri.');
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty ini sudah tidak menerima tawaran.');

        $maxLama = $this->maksimalLamaHari($bounty);

        $data = $request->validate([
            'harga' => ['required', 'integer', 'min:1000', 'max:'.$bounty->budget],
            'lama_hari' => ['required', 'integer', 'min:1', 'max:'.$maxLama],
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
        abort_unless($tawaran->status === 'menunggu', 422, 'Tawaran ini sudah tidak bisa dipilih.');
        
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

    public function edit(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty hanya bisa diedit selama masih terbuka.');

        return view('bounty.edit', [
            'bounty' => $bounty,
            'kategori' => self::KATEGORI,
            'tawaranTertinggi' => (int) $bounty->tawaran()->where('status', 'menunggu')->max('harga'),
        ]);
    }

    public function update(Request $request, Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty hanya bisa diedit selama masih terbuka.');

        $tawaranTertinggi = (int) $bounty->tawaran()->where('status', 'menunggu')->max('harga');

        $data = $request->validate([
            'judul' => ['required', 'max:120'],
            'deskripsi' => ['required', 'min:20'],
            'kriteria' => ['nullable', 'max:500'],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'budget' => ['required', 'integer', 'min:1000', 'max:100000', 'gte:'.$tawaranTertinggi],
            'tenggat' => ['required', 'date', 'after:today'],
        ], [
            'budget.gte' => 'Budget tidak boleh lebih kecil dari tawaran tertinggi yang masih menunggu (Rp'.number_format($tawaranTertinggi, 0, ',', '.').').',
        ]);

        $teks = strtolower($data['judul'].' '.$data['deskripsi']);
        foreach (self::KATA_TERLARANG as $kata) {
            if (str_contains($teks, $kata)) {
                return back()
                    ->withErrors(['judul' => 'Bounty melanggar aturan kategori.'])
                    ->withInput();
            }
        }

        $bounty->update([
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kriteria' => $data['kriteria'] ?? null,
            'kategori' => $data['kategori'],
            'budget' => $data['budget'],
            'tenggat' => $data['tenggat'],
        ]);

        return redirect()->route('bounties.show', $bounty)->with('sukses', 'Bounty sudah diperbarui.');
    }

    public function buktiUpload(Request $request, Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless(in_array($bounty->status, ['diserahkan', 'menunggu_otp'], true), 422, 'Bukti pembayaran hanya bisa diunggah setelah hasil diserahkan.');

        $data = $request->validate([
            'bukti' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf'],
        ], [
            'bukti.max' => 'Ukuran file maksimal 5 MB.',
            'bukti.mimes' => 'Bukti harus berupa JPG, PNG, WEBP, atau PDF.',
        ]);

        $file = $request->file('bukti');

        if ($bounty->bukti_bayar) {
            Storage::disk('local')->delete($bounty->bukti_bayar);
        }

        $bounty->update([
            'bukti_bayar' => Storage::disk('local')->putFile('bukti', $file),
            'bukti_bayar_nama' => mb_substr(basename($file->getClientOriginalName()), 0, 120),
        ]);

        Jejak::catat($bounty, 'bukti_bayar', 'Pembuat mengunggah bukti pembayaran.', Auth::id());
        Jejak::kirim([$bounty->pengerja_id], 'Pembuat mengunggah bukti pembayaran untuk "'.$bounty->judul.'".', route('bounties.show', $bounty), Auth::id());

        return back()->with('sukses', 'Bukti pembayaran sudah diunggah.');
    }

    public function bukti(Bounty $bounty)
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'admin' || in_array($user->id, [$bounty->pembuat_id, $bounty->pengerja_id], true),
            403
        );
        abort_unless($bounty->bukti_bayar && Storage::disk('local')->exists($bounty->bukti_bayar), 404);

        $ekstensi = strtolower(pathinfo($bounty->bukti_bayar, PATHINFO_EXTENSION));
        $nama = $bounty->bukti_bayar_nama ?? basename($bounty->bukti_bayar);
        $header = ['X-Content-Type-Options' => 'nosniff'];

        return in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)
            ? Storage::disk('local')->response($bounty->bukti_bayar, $nama, $header)
            : Storage::disk('local')->download($bounty->bukti_bayar, $nama, $header);
    }

    public function lapor(Request $request, Bounty $bounty)
    {
        abort_if(Auth::id() === $bounty->pembuat_id, 403, 'Kamu tidak bisa melaporkan bounty milikmu sendiri.');

        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:20', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan laporan wajib diisi.',
            'alasan.min' => 'Alasan laporan minimal 20 karakter.',
        ]);

        Laporan::create([
            'pelapor_id' => Auth::id(),
            'bounty_id' => $bounty->id,
            'alasan' => $data['alasan'],
            'status' => 'baru',
        ]);

        Jejak::kirim(Jejak::idAdmin(), 'Ada laporan baru untuk "'.$bounty->judul.'".', route('admin.laporan'), Auth::id());

        return back()->with('sukses', 'Laporan terkirim. Admin akan meninjau.');
    }

    public function updateTawaran(Request $request, Bounty $bounty, Tawaran $tawaran)
    {
        abort_unless(Auth::id() === $tawaran->penawar_id, 403);
        abort_unless($tawaran->bounty_id === $bounty->id, 404);
        abort_unless($tawaran->status === 'menunggu', 422, 'Hanya tawaran yang masih menunggu yang bisa diubah.');
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty ini sudah tidak menerima perubahan tawaran.');

        $maxLama = $this->maksimalLamaHari($bounty);

        $data = $request->validate([
            'harga' => ['required', 'integer', 'min:1000', 'max:'.$bounty->budget],
            'lama_hari' => ['required', 'integer', 'min:1', 'max:'.$maxLama],
            'catatan' => ['required', 'min:10'],
        ], [
            'harga.max' => 'Harga tidak boleh lebih dari budget bounty (Rp'.number_format($bounty->budget, 0, ',', '.').').',
            'catatan.min' => 'Catatan minimal 10 karakter.',
        ]);

        $tawaran->update($data);

        return back()->with('sukses', 'Tawaranmu sudah diperbarui.');
    }

    public function destroy(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'terbuka', 422, 'Hanya bounty terbuka yang bisa dihapus sebagai draf.');
        abort_if($bounty->tawaran()->exists(), 422, 'Bounty yang sudah punya tawaran tidak bisa dihapus. Batalkan saja.');
        abort_if(Laporan::where('bounty_id', $bounty->id)->exists(), 422, 'Bounty yang sudah dilaporkan tidak bisa dihapus.');

        foreach (array_filter([$bounty->hasil_file, $bounty->bukti_bayar]) as $berkas) {
            Storage::disk('local')->delete($berkas);
        }

        $bounty->delete();

        return redirect()->route('bounties.index')->with('sukses', 'Draf bounty sudah dihapus.');
    }

    public function buatUlangOtp(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'menunggu_otp', 422, 'Kode OTP hanya bisa dibuat ulang saat menunggu OTP.');
        abort_unless($bounty->otp_salah >= 5 || now()->gt($bounty->otp_berlaku_sampai), 422, 'Kode OTP masih berlaku dan belum terkunci.');

        $bounty->update([
            'kode_otp' => (string) random_int(100000, 999999),
            'otp_berlaku_sampai' => now()->addHours(48),
            'otp_salah' => 0,
        ]);

        Jejak::catat($bounty, 'otp_dibuat_ulang', 'Pembuat membuat ulang kode OTP.', Auth::id());
        Jejak::kirim(
            [$bounty->pengerja_id],
            'Kode OTP untuk "'.$bounty->judul.'" dibuat ulang. Minta kode baru ke pembuat.',
            route('bounties.show', $bounty),
            Auth::id(),
        );

        return back()->with('sukses', 'Kode OTP baru sudah dibuat.');
    }

    public function tarik(Bounty $bounty, Tawaran $tawaran)
    {
        abort_unless(Auth::id() === $tawaran->penawar_id, 403);
        abort_unless($tawaran->bounty_id === $bounty->id, 404);
        abort_unless($tawaran->status === 'menunggu', 422, 'Hanya tawaran yang masih menunggu yang bisa ditarik.');
        abort_unless($bounty->status === 'terbuka', 422, 'Bounty ini sudah tidak menerima perubahan tawaran.');

        $tawaran->delete();

        return back()->with('sukses', 'Tawaranmu sudah ditarik.');
    }

    public function serah(Request $request, Bounty $bounty)
    {
    abort_unless(Auth::id() === $bounty->pengerja_id, 403);
    abort_unless($bounty->status === 'dikerjakan', 422, 'Hasil hanya bisa diserahkan saat bounty dikerjakan.');

    $data = $request->validate([
        'hasil_link' => ['nullable', 'url:http,https'],
        'hasil_file' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf,zip,docx'],
        'hasil_catatan' => ['required', 'min:10'],
    ], [
        'hasil_link.url' => 'Link harus diawali http:// atau https://.',
        'hasil_file.max' => 'Ukuran file maksimal 5 MB.',
        'hasil_file.mimes' => 'File harus berupa JPG, PNG, WEBP, PDF, ZIP, atau DOCX.',
        'hasil_file.uploaded' => 'File gagal diunggah. Periksa batas upload_max_filesize di PHP.',
    ]);

    if (! $request->filled('hasil_link') && ! $request->hasFile('hasil_file')) {
        return back()
            ->withErrors(['hasil_link' => 'Isi link hasil atau unggah file.'])
            ->withInput();
    }

    $bounty->hasil_link = $data['hasil_link'] ?? null;
    $bounty->hasil_catatan = $data['hasil_catatan'];

    if ($request->hasFile('hasil_file')) {
        $file = $request->file('hasil_file');
        $bounty->hasil_file = Storage::disk('local')->putFile('hasil', $file);
        $bounty->hasil_file_nama = mb_substr(basename($file->getClientOriginalName()), 0, 120);
    }

    $bounty->pindahStatus('diserahkan');

    return back()->with('sukses', 'Hasil terkirim. Tunggu pembuat memeriksa.');
    }

    public function terima(Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'diserahkan', 422, 'Hasil belum diserahkan.');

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

    public function bukaUlang(Request $request, Bounty $bounty)
    {
        abort_unless(Auth::id() === $bounty->pembuat_id, 403);
        abort_unless($bounty->status === 'dikerjakan', 422, 'Hanya bounty yang sedang dikerjakan yang bisa dibuka ulang.');
        abort_unless(now()->startOfDay()->gt($bounty->tenggat), 422, 'Tenggat belum lewat.');

        $data = $request->validate([
            'tenggat_baru' => ['required', 'date', 'after:today'],
        ], [
            'tenggat_baru.required' => 'Tenggat baru wajib diisi.',
            'tenggat_baru.after' => 'Tenggat baru harus setelah hari ini.',
        ]);

        DB::transaction(function () use ($bounty, $data) {
            $bounty->tawaran()->where('status', 'diterima')->update(['status' => 'ditolak']);
            $bounty->pengerja_id = null;
            $bounty->harga_deal = null;
            $bounty->tenggat = $data['tenggat_baru'];
            $bounty->pindahStatus('terbuka');
        });

        return back()->with('sukses', 'Bounty dibuka ulang dengan tenggat baru. Pengerja sebelumnya dilepas.');
    }

    public function hasil(Bounty $bounty)
    {
    $user = Auth::user();

    abort_unless(
        $user->role === 'admin' || in_array($user->id, [$bounty->pembuat_id, $bounty->pengerja_id], true),
        403
    );
    abort_unless($bounty->hasil_file && Storage::disk('local')->exists($bounty->hasil_file), 404);

    $ekstensi = strtolower(pathinfo($bounty->hasil_file, PATHINFO_EXTENSION));
    $nama = $bounty->hasil_file_nama ?? basename($bounty->hasil_file);
    $header = ['X-Content-Type-Options' => 'nosniff'];

    return in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)
        ? Storage::disk('local')->response($bounty->hasil_file, $nama, $header)
        : Storage::disk('local')->download($bounty->hasil_file, $nama, $header);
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
        Bounty::kedaluwarsakanYangLewat();

        $dibuat = Auth::user()->bountyDibuat()
            ->withCount(['tawaran as tawaran_baru' => fn ($q) => $q
                ->whereNull('dilihat_at')
                ->where('status', 'menunggu')])
            ->latest()
            ->get();

        $dikerjakan = Auth::user()->bountyDikerjakan()->latest()->get();

        return view('dashboard', compact('dibuat', 'dikerjakan'));
    }
}