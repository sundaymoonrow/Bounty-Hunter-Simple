<?php

namespace App\Support;

use App\Models\Bounty;
use App\Models\BountyAktivitas;
use App\Models\User;
use App\Notifications\BountyNotification;

class Jejak
{
    public static function catat(Bounty $bounty, string $jenis, string $keterangan, ?int $userId = null): void
    {
        BountyAktivitas::create([
            'bounty_id' => $bounty->id,
            'user_id' => $userId,
            'jenis' => $jenis,
            'keterangan' => $keterangan,
        ]);
    }

    public static function kirim(iterable $userIds, string $pesan, ?string $tautan = null, ?int $kecuali = null): void
    {
        $ids = collect($userIds)
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $kecuali)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return;
        }

        User::whereIn('id', $ids)->get()->each(
            fn (User $user) => $user->notify(new BountyNotification($pesan, $tautan))
        );
    }

    public static function idAdmin(): array
    {
        return User::where('role', 'admin')->pluck('id')->all();
    }
}