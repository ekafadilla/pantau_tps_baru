<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SI Pantau TPS</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://jsdelivr.net">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=1">

<style id="logo-contrast-override">
    .brand-icon {
        background: #f7f8ed !important;
        border: 1px solid #dce8cf !important;
        box-shadow: 0 2px 8px rgba(20, 70, 40, 0.08);
    }

    .brand-icon img {
        object-fit: contain;
    }

    .footer-brand img {
        background: #f7f8ed;
        border: 1px solid #dce8cf;
        border-radius: 9px;
        padding: 3px;
        box-sizing: border-box;
    }

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 18px 0;
        color: #9ca3af;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e5e7eb;
    }

    .google-auth-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        box-sizing: border-box;
        transition: background-color 0.2s, border-color 0.2s, box-shadow 0.2s;
    }

    .google-auth-button:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .google-auth-button svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }
</style>
</head>
<body>

<main class="auth-page">
    <div class="auth-layout">

        <section class="auth-brand-panel">
            <div class="brand">
                <div class="brand-icon">
                    <img src="{{ asset('images/logo-sipantau-tps.png') }}" alt="Logo SI Pantau TPS" style="width:34px;height:34px;object-fit:contain;">
                </div>
                <div>
                    <div class="brand-name">SI PANTAU TPS</div>
                    <div class="brand-description">DLH Kabupaten Indramayu</div>
                </div>
            </div>

            <div class="brand-content">
                <h2>Bersama Wujudkan Lingkungan yang Lebih Bersih.</h2>
                <p>
                    Bergabunglah dengan SI Pantau TPS untuk
                    melaporkan kondisi tempat pembuangan sampah
                    dan ikut berkontribusi menjaga lingkungan.
                </p>
            </div>

            <div class="brand-illustration">
                <div class="illustration-icon">
                    <i class="bi bi-tree"></i>
                </div>
                <div class="illustration-text">
                    <strong>Mulai dari Kepedulian</strong>
                    <span>Satu laporan dapat membantu<br>menjaga lingkungan bersama.</span>
                </div>
            </div>

            <div class="brand-footer">
                Sistem Informasi Pemantauan Tempat Pembuangan Sampah
            </div>
        </section>

        <section class="auth-form-panel">

            <div class="auth-heading">
                <h1>Buat Akun Baru</h1>
                <p>Lengkapi informasi berikut untuk mulai menggunakan SI Pantau TPS.</p>
            </div>

            @if ($errors->any())
                <div class="auth-error">
                    Periksa kembali data yang Anda masukkan.
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="toggle-password" data-target="password" aria-label="Lihat password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang password"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Lihat konfirmasi password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-button">
                    Buat Akun
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="auth-divider">atau</div>

            <a href="{{ route('google.redirect') }}" class="google-auth-button">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>

            <div class="auth-switch">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="auth-link">Masuk sekarang</a>
            </div>

            <a href="{{ route('landing') }}" class="back-home">
                <i class="bi bi-arrow-left"></i>
                Kembali ke halaman utama
            </a>

        </section>
    </div>
</main>

<script>
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            const isHidden = target.type === 'password';

            target.type = isHidden ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !isHidden);
            icon.classList.toggle('bi-eye-slash', isHidden);

            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Lihat password'
            );
        });
    });
</script>

</body>
</html>
