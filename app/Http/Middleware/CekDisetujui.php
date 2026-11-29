<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekDisetujui
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status_akun === 'ditangguhkan') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Akunmu ditangguhkan. Hubungi admin sekolah.']);
        }

        if ($user && $user->approved_at === null && $user->role !== 'admin') {
            return redirect()->route('menunggu');
        }

        return $next($request);
    }
}