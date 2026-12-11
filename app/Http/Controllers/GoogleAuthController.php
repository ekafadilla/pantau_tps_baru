<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GoogleAuthController extends Controller
{
    public function redirect(): View|RedirectResponse
    {
        // Tampilkan halaman pilih akun Google simulasi untuk demo tugas
        return view('auth.google-simulasi');
    }

    public function callback(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();
        $isNewUser = false;

        if ($user) {
            if ($user->role !== 'masyarakat') {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun ini tidak dapat masuk menggunakan Google.']);
            }
        } else {
            $user = User::create([
                'name' => $request->name,
                'email' => $email,
                'google_id' => 'google_'.Str::random(16),
                'password' => Hash::make(Str::random(32)),
                'role' => 'masyarakat',
                'email_verified_at' => null,
            ]);

            $isNewUser = true;
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if (!$user->hasVerifiedEmail()) {
            if ($isNewUser) {
                try {
                    $user->sendEmailVerificationNotification();
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            return redirect()->route('verification.notice');
        }

        return redirect()->route('dashboard.role', ['role' => 'masyarakat']);
    }
}
