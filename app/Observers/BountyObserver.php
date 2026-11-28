<?php

namespace App\Observers;

use App\Models\Bounty;
use App\Support\Jejak;

class BountyObserver
{
    private const FIELD_EDIT = ['judul', 'deskripsi', 'kriteria', 'kategori', 'budget', 'tenggat'];

    public function created(Bounty $bounty): void
    {
        Jejak::catat($bounty, 'dipasang', 'Bounty dipasang.', $bounty->pembuat_id);
    }

    public function updated(Bounty $bounty): void
    {
        if ($bounty->wasChanged('status')) {
            $this->perubahanStatus($bounty);

            return;
        }

        if (collect(self::FIELD_EDIT)->contains(fn ($f) => $bounty->wasChanged($f))) {
            Jejak::catat($bounty, 'diperbarui', 'Pembuat memperbarui detail bounty.', $bounty->pembuat_id);

            Jejak::kirim(
                $bounty->tawaran()->where('status', 'menunggu')->pluck('penawar_id'),
                'Bounty "'.$bounty->judul.'" diperbarui oleh pembuatnya. Cek kembali tawaranmu.',
                route('bounties.show', $bounty),
                $bounty->pembuat_id,
            );
        }
    }

    private function perubahanStatus(Bounty $bounty): void
    {
        $tautan = route('bounties.show', $bounty);
        $judul = '"'.$bounty->judul.'"';
        $pembuat = $bounty->pembuat_id;
        $pengerja = $bounty->pengerja_id;

        switch ($bounty->status) {
            case 'dikerjakan':
                Jejak::catat($bounty, 'dipilih', 'Pengerja dipilih dan pekerjaan dimulai.', $pembuat);
                Jejak::kirim([$pengerja], 'Kamu dipilih untuk mengerjakan '.$judul.'.', $tautan, $pembuat);
                Jejak::kirim(
                    $bounty->tawaran()->where('status', 'ditolak')->pluck('penawar_id'),
                    'Tawaranmu untuk '.$judul.' belum terpilih. Terima kasih sudah menawar.',
                    $tautan,
                    $pembuat,
                );
                break;

            case 'diserahkan':
                Jejak::catat($bounty, 'diserahkan', 'Pengerja menyerahkan hasil.', $pengerja);
                Jejak::kirim([$pembuat], 'Hasil untuk '.$judul.' sudah diserahkan. Silakan periksa.', $tautan, $pengerja);
                break;

            case 'menunggu_otp':
                Jejak::catat($bounty, 'otp_dibuat', 'Pembuat menerima hasil dan membuat kode OTP.', $pembuat);
                Jejak::kirim([$pengerja], 'Hasil untuk '.$judul.' diterima. Minta kode OTP ke pembuat setelah pembayaran.', $tautan, $pembuat);
                break;

            case 'selesai':
                Jejak::catat($bounty, 'selesai', 'Bounty selesai dengan kode OTP yang benar.', $pengerja);
                Jejak::kirim([$pembuat, $pengerja], 'Bounty '.$judul.' sudah selesai. Jangan lupa beri ulasan.', $tautan);
                break;

            case 'dibatalkan':
                Jejak::catat($bounty, 'dibatalkan', 'Pembuat membatalkan bounty.', $pembuat);
                Jejak::kirim(
                    $bounty->tawaran()->where('status', 'menunggu')->pluck('penawar_id'),
                    'Bounty '.$judul.' dibatalkan oleh pembuatnya.',
                    $tautan,
                    $pembuat,
                );
                break;

            case 'sengketa':
                Jejak::catat($bounty, 'sengketa', 'Sengketa diajukan dan menunggu keputusan admin.');
                Jejak::kirim([$pembuat, $pengerja], 'Sengketa diajukan untuk '.$judul.'. Admin akan meninjau.', $tautan);
                Jejak::kirim(Jejak::idAdmin(), 'Sengketa baru untuk '.$judul.' perlu ditinjau.', $tautan);
                break;

            case 'terbuka':
                Jejak::catat($bounty, 'dibuka_ulang', 'Bounty dibuka kembali.', $pembuat);
                Jejak::kirim([$bounty->getOriginal('pengerja_id')], 'Kamu dilepas dari '.$judul.'. Bounty dibuka kembali.', $tautan, $pembuat);
                Jejak::kirim(
                    $bounty->tawaran()->where('status', 'menunggu')->pluck('penawar_id'),
                    'Bounty '.$judul.' dibuka kembali. Kamu bisa menawar lagi.',
                    $tautan,
                    $pembuat,
                );
                break;

            case 'kedaluwarsa':
                Jejak::catat($bounty, 'kedaluwarsa', 'Tenggat lewat dan bounty ditutup.');
                Jejak::kirim([$pembuat], 'Tenggat '.$judul.' sudah lewat. Bounty ditutup.', $tautan);
                break;
        }
    }
}