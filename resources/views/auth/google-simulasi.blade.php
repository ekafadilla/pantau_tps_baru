<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <title>Pilih akun - Login dengan Google</title>
    <style>
        body { font-family: 'Segoe UI', Roboto, Arial, sans-serif; background: #f0f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 36px 32px; border-radius: 24px; width: 100%; max-width: 400px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { display: flex; align-items: center; gap: 10px; font-size: 14px; color: #5f6368; padding-bottom: 16px; border-bottom: 1px solid #e5e7eb; margin-bottom: 24px; }
        h1 { font-size: 24px; font-weight: 500; margin: 0 0 6px; color: #1f1f1f; }
        p.sub { font-size: 14px; color: #444746; margin: 0 0 20px; }
        p.sub strong { color: #0b57d0; }
        .account-list { display: flex; flex-direction: column; gap: 4px; }
        .account-btn { display: flex; align-items: center; gap: 14px; width: 100%; padding: 12px 10px; background: transparent; border: none; border-bottom: 1px solid #f1f3f4; text-align: left; cursor: pointer; border-radius: 10px; transition: background 0.15s; }
        .account-btn:hover { background: #f3f6fc; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #0b57d0; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 15px; flex-shrink: 0; }
        .account-btn:nth-child(2) .avatar { background: #188038; }
        .account-btn:nth-child(3) .avatar { background: #d93025; }
        .account-btn:nth-child(4) .avatar { background: #f29900; }
        .info { overflow: hidden; }
        .name { font-size: 14px; font-weight: 600; color: #1f1f1f; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .email { font-size: 12px; color: #5f6368; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .footer { margin-top: 24px; font-size: 12px; color: #5f6368; line-height: 1.5; }
        .back { display: inline-block; margin-top: 14px; font-size: 13px; font-weight: 500; color: #0b57d0; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <svg width="18" height="18" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Login dengan Google</span>
        </div>

        <h1>Pilih akun</h1>
        <p class="sub">untuk melanjutkan ke <strong>SI Pantau TPS</strong></p>

        <div class="account-list">
            @foreach($akunTersedia as $akun)
                <form action="{{ route('google.callback') }}" method="GET">
                    <input type="hidden" name="name" value="{{ $akun['name'] }}">
                    <input type="hidden" name="email" value="{{ $akun['email'] }}">
                    <button type="submit" class="account-btn">
                        <div class="avatar">{{ strtoupper(substr($akun['name'], 0, 1)) }}</div>
                        <div class="info">
                            <div class="name">{{ $akun['name'] }}</div>
                            <div class="email">{{ $akun['email'] }}</div>
                        </div>
                    </button>
                </form>
            @endforeach
        </div>

        <div class="footer">
            Untuk melanjutkan, Google akan membagikan nama, alamat email, dan foto profil Anda ke SI Pantau TPS tanpa perlu mengisi username manual.
        </div>
        <a href="{{ route('login') }}" class="back">← Kembali ke halaman masuk</a>
    </div>
</body>
</html>
