<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserSession
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Ambil updated_at user terbaru dari DB
            $currentUpdatedAt = Auth::user()->fresh()->updated_at?->timestamp;
            // Ambil nilai yang disimpan di session saat login
            $sessionUpdatedAt = $request->session()->get('user_updated_at');

            if ($sessionUpdatedAt !== null && $currentUpdatedAt !== $sessionUpdatedAt) {
                // Data user berubah — paksa logout
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'username' => 'Data akun Anda telah diperbarui. Silakan login kembali.',
                ]);
            }
        }

        return $next($request);
    }
}
