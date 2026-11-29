<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\BountyObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([BountyObserver::class])]
class Bounty extends Model
{
    protected $fillable = [
        'pembuat_id', 'pengerja_id', 'judul', 'deskripsi', 'kriteria', 'kategori', 'budget', 'harga_deal', 'tenggat', 'status', 'hasil_link', 'hasil_file', 'hasil_file_nama', 'bukti_bayar', 'bukti_bayar_nama' ,'kode_otp', 'hasil_catatan', 'otp_berlaku_sampai', 'otp_salah', 'alasan_sengketa',
    ];

    protected $casts = [
        'tenggat' => 'date',
        'otp_berlaku_sampai' => 'datetime',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'pembuat_id');
    }

    public function pengerja()
    {
        return $this->belongsTo(User::class, 'pengerja_id');
    }

    public function tawaran()
    {
        return $this->hasMany(Tawaran::class);
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function aktivitas()
    {
        return $this->hasMany(BountyAktivitas::class)->latest();
    }

        /** Tandai bounty terbuka yang tenggatnya sudah lewat sebagai kedaluwarsa. */
    public static function kedaluwarsakanYangLewat(): void
    {
        static::where('status', 'terbuka')
            ->where('tenggat', '<', now()->toDateString())
            ->get()
            ->each(fn (self $bounty) => $bounty->update(['status' => 'kedaluwarsa']));
    }

    public function bisaPindah($baru)
    {
        $aturan = [
            'terbuka' => ['dikerjakan', 'dibatalkan', 'kedaluwarsa'],
            'dikerjakan' => ['diserahkan', 'terbuka', 'sengketa'],
            'diserahkan' => ['menunggu_otp', 'sengketa'],
            'menunggu_otp' => ['selesai', 'sengketa'],
            'sengketa' => ['selesai', 'dibatalkan', 'terbuka'],
        ];

        return in_array($baru, $aturan[$this->status] ?? []);
    }

        public function sisaHari(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->tenggat, false);
    }

    public function sisaTeks(): string
    {
        $hari = $this->sisaHari();

        return match (true) {
            $hari > 0 => $hari.' hari lagi',
            $hari === 0 => 'hari ini',
            default => 'lewat tenggat',
        };
    }

    public function pindahStatus($baru)
    {
        if (!$this->bisaPindah($baru)) {
            throw new \Exception("Status tidak boleh pindah dari {$this->status} ke {$baru}");
        }

        $this->status = $baru;
        $this->save();
    }
}
