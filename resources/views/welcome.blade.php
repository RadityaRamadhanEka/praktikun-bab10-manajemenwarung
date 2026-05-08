<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Warung HMDTIF</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; max-width: 500px; width: 90%; }
        h1 { color: #2c3e50; margin-bottom: 0.5rem; }
        p { color: #7f8c8d; margin-bottom: 2rem; }
        .btn { display: inline-block; padding: 12px 24px; margin: 5px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: all 0.3s ease; border: none; font-size: 1rem; cursor: pointer; }
        .btn-primary { background-color: #3498db; color: white; }
        .btn-primary:hover { background-color: #2980b9; transform: translateY(-2px); }
        .btn-success { background-color: #27ae60; color: white; }
        .btn-success:hover { background-color: #219150; transform: translateY(-2px); }
        .btn-danger { background-color: #e74c3c; color: white; width: 100%; margin-top: 1rem; }
        .btn-danger:hover { background-color: #c0392b; }
        .auth-info { margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Warung HMDTIF</h1>
        <p>Sistem Informasi Manajemen Menu dan Inventaris Makanan</p>

        @auth
            <div class="auth-info">
                <h3 style="color: #27ae60; margin-bottom: 5px;">Autentikasi Berhasil</h3>
                <p style="margin-bottom: 20px;">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>.</p>
                
                <a href="{{ route('menu-warung.index') }}" class="btn btn-success">
                    Buka Dashboard Manajemen
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Akhiri Sesi (Logout)</button>
                </form>
            </div>
        @endauth

        @guest
            <div class="auth-info">
                <p>Sistem terproteksi. Silakan identifikasi diri Anda:</p>
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk (Login)</a>
                <a href="{{ route('register') }}" class="btn btn-primary" style="background-color: #95a5a6;">Daftar Akun</a>
            </div>
        @endguest
    </div>

</body>
</html>