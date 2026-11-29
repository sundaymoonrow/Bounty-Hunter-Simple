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
        $tawaran->loadMissing(['bounty', 'penawar']);
        $bounty = $tawaran->bounty;
        $tautan = route('bounties.show', $bounty);

        if ($tawaran->wasChanged('status') && $tawaran->status === 'diterima') {
            Jejak::kirim(
                [$tawaran->penawar_id],
                'Tawaranmu untuk "'.$bounty->judul.'" diterima. Kamu dipilih sebagai pengerja.',
                $tautan,
                $bounty->pembuat_id,
            );

            return;
        }

        if (! $tawaran->wasChanged('status') && $tawaran->wasChanged(['harga', 'lama_hari', 'catatan'])) {
            $rupiah = 'Rp'.number_format($tawaran->harga, 0, ',', '.');

            Jejak::catat($bounty, 'ubah_tawaran', $tawaran->penawar->name.' mengubah tawarannya menjadi '.$rupiah.' ('.$tawaran->lama_hari.' hari).', $tawaran->penawar_id);
            Jejak::kirim(
                [$bounty->pembuat_id],
                $tawaran->penawar->name.' mengubah tawarannya untuk "'.$bounty->judul.'" menjadi '.$rupiah.' ('.$tawaran->lama_hari.' hari).',
                $tautan,
                $tawaran->penawar_id,
            );
        }
    }
}