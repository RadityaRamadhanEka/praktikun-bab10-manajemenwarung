<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Warung HMDTIF</title>
    <style>
        /* Menggunakan style yang identik dengan halaman create untuk konsistensi */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 40px; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 600px; margin: auto; }
        h2 { color: #2c3e50; border-bottom: 3px solid #f1c40f; padding-bottom: 12px; margin-top: 0; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
        input[type="text"], input[type="number"], select { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 1rem; transition: border-color 0.3s; background-color: #fafafa;
        }
        input:focus, select:focus { border-color: #f1c40f; outline: none; background-color: #fff; }

        .error-box { background-color: #fdeaea; color: #c0392b; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .error-box ul { margin: 0; padding-left: 20px; }

        .action-buttons { display: flex; gap: 10px; margin-top: 30px; }
        .btn { padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; transition: all 0.2s; font-size: 1rem; }
        .btn-update { background-color: #f1c40f; color: #333; flex: 2; }
        .btn-update:hover { background-color: #d4ac0d; }
        .btn-cancel { background-color: #95a5a6; color: white; flex: 1; text-align: center; }
        .btn-cancel:hover { background-color: #7f8c8d; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Menu Warung</h2>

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

    <form action="{{ route('menu-warung.update', $menuWarung->id) }}" method="POST">
        @csrf
        {{-- Method Spoofing: Memaksa form HTML yang aslinya POST menjadi PUT untuk Update --}}
        @method('PUT')

        <div class="form-group">
            <label for="nama_makanan">Nama Makanan/Minuman</label>
            <input type="text" name="nama_makanan" id="nama_makanan" value="{{ old('nama_makanan', $menuWarung->nama_makanan) }}" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            {{-- Kategori dibuat read-only atau disabled pada edit form biasanya, tapi kita biarkan bisa diubah sesuai arsitektur CRUD dasar --}}
            <select name="kategori" id="kategori" required>
                <option value="Makanan" {{ (old('kategori', $menuWarung->kategori) == 'Makanan') ? 'selected' : '' }}>Makanan</option>
                <option value="Minuman" {{ (old('kategori', $menuWarung->kategori) == 'Minuman') ? 'selected' : '' }}>Minuman</option>
                <option value="Camilan" {{ (old('kategori', $menuWarung->kategori) == 'Camilan') ? 'selected' : '' }}>Camilan</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="stok">Stok (Porsi/Botol)</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok', $menuWarung->stok) }}" min="0" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga', $menuWarung->harga) }}" min="0" required>
            </div>
        </div>

        <div class="action-buttons">
            <button type="submit" class="btn btn-update">Perbarui Data</button>
            <a href="{{ route('menu-warung.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

</body>
</html>