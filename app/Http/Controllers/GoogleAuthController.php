<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    private function menggunakanGoogleAsli(): bool
    {
        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');

        return filled($clientId)
            && filled($clientSecret)
            && !str_starts_with($clientId, 'isi_client_id')
            && !str_starts_with($clientSecret, 'isi_client_secret');
    }

    public function redirect(): View|RedirectResponse
    {
        if ($this->menggunakanGoogleAsli() && class_exists(Socialite::class)) {
            return Socialite::driver('google')
                ->with(['prompt' => 'select_account'])
                ->redirect();
        }

        if (!app()->environment('local')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login Google belum tersedia.']);
        }

        // Ambil akun masyarakat yang sudah ada di database + akun demo siap klik (tanpa ketik username)
        $akunTersedia = User::where('role', 'masyarakat')
            ->select('name', 'email')
            ->latest('id')
            ->take(4)
            ->get()
            ->toArray();

        $akunDefault = [
            ['name' => 'Zulfah Lopez', 'email' => 'zulfahlopez@gmail.com'],
            ['name' => 'Warga Indramayu', 'email' => 'warga.indramayu@gmail.com'],
            ['name' => 'Pelapor Karangampel', 'email' => 'pelapor.karangampel@gmail.com'],
        ];

        $emailsSudahAda = array_column($akunTersedia, 'email');
        foreach ($akunDefault as $default) {
            if (!in_array($default['email'], $emailsSudahAda, true)) {
                $akunTersedia[] = $default;
            }
        }

        return view('auth.google-simulasi', compact('akunTersedia'));
    }

    public function callback(Request $request): RedirectResponse
    {
        if (!app()->environment('local') &&
            (!$this->menggunakanGoogleAsli() ||
             !class_exists(Socialite::class) ||
             !$request->filled('code'))) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Autentikasi Google tidak valid.']);
        }

        if ($this->menggunakanGoogleAsli() && class_exists(Socialite::class) && $request->filled('code')) {
            try {
                $googleUser = Socialite::driver('google')->user();
                if (!filter_var($googleUser->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)
                    || !filter_var($googleUser->getEmail(), FILTER_VALIDATE_EMAIL)
                    || !filled($googleUser->getId())) {
                    return redirect()->route('login')
                        ->withErrors(['email' => 'Identitas Google tidak dapat diverifikasi.']);
                }
                $email = $googleUser->getEmail();
                $name = $googleUser->getName() ?: explode('@', $email)[0];
                $googleId = $googleUser->getId();
            } catch (\Throwable $e) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Gagal terhubung ke akun Google. Silakan coba lagi.']);
            }
        } else {
            $request->validate([
                'name'  => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
            ]);

            $email = $request->email;
            $name = $request->name;
            $googleId = 'google_' . md5($email);
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            if ($user->role !== 'masyarakat') {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun petugas/admin tidak dapat masuk menggunakan Google.']);
            }

            if (!app()->environment('local') &&
                filled($user->google_id) &&
                (string) $user->google_id !== (string) $googleId) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Google tidak cocok. Hubungi administrator.']);
            }
            if (empty($user->google_id)) {
                $user->google_id = $googleId;
            }
            if (empty($user->email_verified_at)) {
                $user->email_verified_at = now();
            }
            $user->save();
        } else {
            // Langsung buat akun otomatis tanpa form username tambahan & langsung terverifikasi
            $user = User::create([
                'name'              => $name,
                'email'             => $email,
                'google_id'         => $googleId,
                'password'          => Hash::make(Str::random(32)),
                'role'              => 'masyarakat',
                'email_verified_at' => now(),
                'skor_kredibilitas' => 100,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('dashboard.role', ['role' => 'masyarakat']);
    }
}
