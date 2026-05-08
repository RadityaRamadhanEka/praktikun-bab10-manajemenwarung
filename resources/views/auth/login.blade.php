<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf - Warung HMDTIF</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .auth-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 400px; width: 90%; }
        h2 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 12px; margin-top: 0; margin-bottom: 25px; text-align: center; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; font-size: 0.9rem; text-align: center; font-weight: bold; }
        .error-box { background-color: #fdeaea; color: #c0392b; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb; font-size: 0.9rem; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
        input:focus { border-color: #3498db; outline: none; }
        .btn-auth { width: 100%; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1rem; transition: background 0.3s; }
        .btn-auth:hover { background-color: #2980b9; }
        .auth-footer { margin-top: 20px; text-align: center; color: #7f8c8d; font-size: 0.9rem; }
        .auth-footer a { color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Otorisasi Staf</h2>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email terdaftar">
        </div>

        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="password" name="password" required placeholder="Masukkan kata sandi">
        </div>

        <button type="submit" class="btn-auth">Verifikasi Kredensial</button>
    </form>

    <div class="auth-footer">
        Belum memiliki akun staf? <a href="{{ route('register') }}">Registrasi</a><br><br>
        <a href="{{ url('/') }}" style="color: #95a5a6; font-weight: normal;">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>