<?php

namespace App\Http\Responses;

use App\Http\Controllers\LoginController;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;

/**
 * Dipanggil Fortify setelah kode 2FA (atau kode pemulihan) valid.
 * Mencatat login seperti jalur login biasa, lalu mengarahkan ke dashboard sesuai peran.
 */
class TwoFactorLoginResponse implements TwoFactorLoginResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();

        $user->touch();

        try {
            ActivityLog::create([
                'user_id'     => $user->id,
                'activity'    => 'Login ke sistem (2FA)',
                'description' => 'Login ke sistem (2FA)',
            ]);
        } catch (\Throwable $e) {
            // Abaikan jika struktur tabel activity_logs berbeda
        }

        $route = LoginController::dashboardRouteFor($user->role);

        if ($route === null) {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Role pengguna tidak dikenali.',
            ]);
        }

        return redirect()->route($route);
    }
}
