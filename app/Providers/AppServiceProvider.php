<?php

namespace App\Providers;

use App\Models\Bounty;
use App\Models\Tawaran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Angka badge di navigasi. Dihitung sekali per halaman, dibagikan ke layouts.navigation.
        View::composer('layouts.navigation', function ($view) {
            $user = Auth::user();

            $notif = ['tawaran' => 0, 'persetujuan' => 0, 'sengketa' => 0, 'pesan' => 0];

            if ($user) {
                $notif['pesan'] = $user->unreadNotifications()->count();
            }

            if ($user) {
                // Tawaran yang belum pernah dibuka pembuat, pada bounty miliknya yang masih terbuka.
                $notif['tawaran'] = Tawaran::query()
                    ->where('status', 'menunggu')
                    ->whereNull('dilihat_at')
                    ->whereHas('bounty', fn ($q) => $q
                        ->where('pembuat_id', $user->id)
                        ->where('status', 'terbuka'))
                    ->count();

                if ($user->role === 'admin') {
                    $notif['persetujuan'] = User::whereNull('approved_at')
                        ->where('role', '!=', 'admin')
                        ->count();

                    $notif['sengketa'] = Bounty::where('status', 'sengketa')->count();
                }
            }

            $view->with('notif', $notif);
        });
    }
}