<?php

namespace App\Observers;

use App\Models\Tawaran;
use App\Support\Jejak;

class TawaranObserver
{
    public function created(Tawaran $tawaran): void
    {
        $tawaran->loadMissing(['bounty', 'penawar']);
        $bounty = $tawaran->bounty;
        $rupiah = 'Rp'.number_format($tawaran->harga, 0, ',', '.');

        Jejak::catat($bounty, 'tawar', $tawaran->penawar->name.' menawar '.$rupiah.' ('.$tawaran->lama_hari.' hari).', $tawaran->penawar_id);
        Jejak::kirim(
            [$bounty->pembuat_id],
            $tawaran->penawar->name.' menawar '.$rupiah.' untuk "'.$bounty->judul.'".',
            route('bounties.show', $bounty),
            $tawaran->penawar_id,
        );
    }

    public function deleted(Tawaran $tawaran): void
    {
        $tawaran->loadMissing(['bounty', 'penawar']);
        $bounty = $tawaran->bounty;

        Jejak::catat($bounty, 'tarik', $tawaran->penawar->name.' menarik tawarannya.', $tawaran->penawar_id);
        Jejak::kirim(
            [$bounty->pembuat_id],
            $tawaran->penawar->name.' menarik tawarannya untuk "'.$bounty->judul.'".',
            route('bounties.show', $bounty),
            $tawaran->penawar_id,
        );
    }

    public function updated(Tawaran $tawaran): void
    {
        if (! $tawaran->wasChanged('status') || $tawaran->status !== 'diterima') {
            return;
        }

        $tawaran->loadMissing('bounty');
        $bounty = $tawaran->bounty;

        Jejak::kirim(
            [$tawaran->penawar_id],
            'Tawaranmu untuk "'.$bounty->judul.'" diterima. Kamu dipilih sebagai pengerja.',
            route('bounties.show', $bounty),
            $bounty->pembuat_id,
        );
    }
}