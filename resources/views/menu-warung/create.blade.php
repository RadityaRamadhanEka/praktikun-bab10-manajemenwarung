<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Warung HMDTIF</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 40px; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 600px; margin: auto; }
        h2 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 12px; margin-top: 0; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
        input[type="text"], input[type="number"], select { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 1rem; transition: border-color 0.3s;
        }
        input:focus, select:focus { border-color: #3498db; outline: none; box-shadow: 0 0 5px rgba(52, 152, 219, 0.2); }

        .error-box { background-color: #fdeaea; color: #c0392b; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .error-box ul { margin: 0; padding-left: 20px; }

        .action-buttons { display: flex; gap: 10px; margin-top: 30px; }
        .btn { padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; transition: all 0.2s; font-size: 1rem; }
        .btn-save { background-color: #27ae60; color: white; flex: 2; }
        .btn-save:hover { background-color: #219150; }
        .btn-cancel { background-color: #95a5a6; color: white; flex: 1; text-align: center; }
        .btn-cancel:hover { background-color: #7f8c8d; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Menu Baru</h2>

    @if ($errors->any())
        <div class="error-box">
            <strong>Terdapat kesalahan input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menu-warung.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama_makanan">Nama Makanan/Minuman</label>
            <input type="text" name="nama_makanan" id="nama_makanan" value="{{ old('nama_makanan') }}" placeholder="Contoh: Nasi Goreng Gila" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select name="kategori" id="kategori" required>
                <option value="" disabled selected>Pilih Kategori</option>
                <option value="Makanan" {{ old('kategori') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="Camilan" {{ old('kategori') == 'Camilan' ? 'selected' : '' }}>Camilan</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="stok">Stok (Porsi/Botol)</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok') }}" placeholder="0" min="0" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" placeholder="10000" min="0" required>
            </div>
        </div>

        <div class="action-buttons">
            <button type="submit" class="btn btn-save">Simpan ke Sistem</button>
            <a href="{{ route('menu-warung.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

</body>
</html>