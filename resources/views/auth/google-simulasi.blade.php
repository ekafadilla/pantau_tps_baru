<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akun Google - SI Pantau TPS</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 36px; border-radius: 20px; width: 100%; max-width: 400px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .logo { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #5f6368; margin-bottom: 20px; }
        h1 { font-size: 22px; margin: 0 0 8px; color: #1f1f1f; }
        p { font-size: 14px; color: #444746; margin: 0 0 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 16px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; padding: 12px; background: #0b57d0; color: #fff; border: none; border-radius: 24px; font-weight: 600; font-size: 14px; cursor: pointer; }
        button:hover { background: #0842a0; }
        .back { display: block; text-align: center; margin-top: 16px; font-size: 13px; color: #0b57d0; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <svg width="18" height="18" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Login dengan Google</span>
        </div>

        <h1>Pilih akun</h1>
        <p>untuk melanjutkan ke <strong>SI Pantau TPS</strong></p>

        <form action="{{ route('google.callback') }}" method="GET">
            <label for="name">Nama Akun Google</label>
            <input type="text" id="name" name="name" placeholder="Contoh: Zulfah Lopez" required>

            <label for="email">Alamat Gmail</label>
            <input type="email" id="email" name="email" placeholder="contoh@gmail.com" required>

            <button type="submit">Lanjutkan dengan Google</button>
        </form>

        <a href="{{ route('register') }}" class="back">Batal dan kembali</a>
    </div>
</body>
</html>
