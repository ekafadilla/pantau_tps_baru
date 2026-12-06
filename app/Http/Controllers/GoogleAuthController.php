<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Sesi login Google tidak valid. Silakan coba kembali.',
                ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Login Google gagal. Silakan coba kembali.',
                ]);
        }

        $googleId = $googleUser->getId();
        $email = $googleUser->getEmail();
        $verified = ($googleUser->user['verified_email'] ?? false) === true;

        if (!$googleId || !$email || !$verified) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Google tidak memberikan email terverifikasi.',
                ]);
        }

        $user = User::where('google_id', $googleId)->first();

        if ($user) {
            if ($user->role !== 'masyarakat') {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Akun ini tidak dapat masuk menggunakan Google.',
                    ]);
            }

            if (strcasecmp($user->email, $email) !== 0) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Email akun Google berubah. Hubungi administrator.',
                    ]);
            }

            if (!$user->hasVerifiedEmail()) {
                $user->forceFill([
                    'email_verified_at' => now(),
                ])->save();
            }
        } else {
            $existing = User::where('email', $email)->first();

            if ($existing) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Email ini sudah terdaftar. Silakan masuk menggunakan email dan kata sandi terlebih dahulu.',
                    ]);
            }

            $user = User::create([
                'name' => $googleUser->getName() ?: 'Pengguna Google',
                'email' => $email,
                'google_id' => $googleId,
                'password' => Hash::make(Str::random(64)),
                'role' => 'masyarakat',
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->route('dashboard.role', [
            'role' => 'masyarakat',
        ]);
    }
}