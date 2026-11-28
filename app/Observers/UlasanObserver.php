<?php

namespace App\Observers;

use App\Models\Ulasan;
use App\Support\Jejak;

class UlasanObserver
{
    public function created(Ulasan $ulasan): void
    {
        $ulasan->loadMissing(['bounty', 'dari']);

        Jejak::kirim(
            [$ulasan->untuk_id],
            $ulasan->dari->name.' memberi ulasan '.$ulasan->bintang.' bintang untuk kamu di "'.$ulasan->bounty->judul.'".',
            route('pengguna.show', $ulasan->untuk_id),
            $ulasan->dari_id,
        );
    }
}