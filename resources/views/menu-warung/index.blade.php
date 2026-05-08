<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Warung HMDTIF</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 40px; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 1000px; margin: auto; }
        h2 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 12px; margin-top: 0; }
        
        .alert { padding: 15px; margin-bottom: 25px; border-radius: 6px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; font-weight: 500; }
        
        .action-bar { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 10px 18px; text-decoration: none; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; transition: all 0.2s; display: inline-block; }
        .btn-add { background-color: #27ae60; color: white; }
        .btn-add:hover { background-color: #219150; }
        .btn-edit { background-color: #f1c40f; color: #333; font-size: 0.85rem; }
        .btn-delete { background-color: #e74c3c; color: white; font-size: 0.85rem; }
        .btn-back { background-color: #95a5a6; color: white; }
        .btn-back:hover { background-color: #7f8c8d; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #3498db; color: white; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        tr:hover { background-color: #fcfcfc; }
        
        .empty-state { text-align: center; padding: 40px; color: #95a5a6; font-style: italic; font-size: 1.1rem; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Menu Makanan Warung HMDTIF</h2>

    @if(session('success'))
        <div class="alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="action-bar">
        <a href="{{ url('/') }}" class="btn btn-back">← Kembali ke Beranda</a>
        @auth
            <a href="{{ route('menu-warung.create') }}" class="btn btn-add">+ Tambah Menu Baru</a>
        @endauth
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Makanan</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                @auth <th>Kendali Staf</th> @endauth
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td><strong>{{ $menu->nama_makanan }}</strong></td>
                    <td><span style="background: #ecf0f1; padding: 3px 8px; border-radius: 4px;">{{ $menu->kategori }}</span></td>
                    <td>{{ $menu->stok }} Porsi</td>
                    <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                    
                    @auth
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('menu-warung.edit', $menu->id) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('menu-warung.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu {{ $menu->nama_makanan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::check() ? 5 : 4 }}" class="empty-state">
                        <p>Belum ada data menu makanan tersedia saat ini.</p>
                        @auth <p style="font-size: 0.9rem; font-style: normal; color: #27ae60;">Silakan gunakan tombol "Tambah Menu Baru".</p> @endauth
                        @guest <p style="font-size: 0.9rem; font-style: normal;">Silakan Login untuk mengelola data warung.</p> @endguest
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>