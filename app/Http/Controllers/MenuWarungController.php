<?php

namespace App\Http\Controllers;

use App\Models\MenuWarung;
use Illuminate\Http\Request;

class MenuWarungController extends Controller
{
    /**
     * READ: Menampilkan daftar seluruh menu makanan.
     */
    public function index()
    {
        $menus = MenuWarung::all();
        return view('menu-warung.index', compact('menus'));
    }

    /**
     * CREATE: Menampilkan formulir tambah menu.
     */
    public function create()
    {
        return view('menu-warung.create');
    }

    /**
     * STORE: Memproses penyimpanan data baru ke basis data.
     */
    public function store(Request $request)
    {
        // Proses validasi ketat (Data Integrity)
        $validated = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'kategori'     => 'required|in:Makanan,Minuman,Camilan',
            'stok'         => 'required|integer|min:0',
            'harga'        => 'required|integer|min:0',
        ]);

        MenuWarung::create($validated);

        return redirect()->route('menu-warung.index')
                         ->with('success', 'Data menu berhasil ditambahkan ke sistem.');
    }

    /**
     * SHOW: Rute spesifik, dikembalikan ke index agar tidak tabrakan.
     */
    public function show(MenuWarung $menuWarung)
    {
        return redirect()->route('menu-warung.index');
    }

    /**
     * EDIT: Menampilkan formulir pembaruan data.
     */
    public function edit(MenuWarung $menuWarung)
    {
        return view('menu-warung.edit', compact('menuWarung'));
    }

    /**
     * UPDATE: Memproses pembaruan data yang sudah ada.
     */
    public function update(Request $request, MenuWarung $menuWarung)
    {
        $validated = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'stok'         => 'required|integer|min:0',
            'harga'        => 'required|integer|min:0',
        ]);

        $menuWarung->update($validated);

        return redirect()->route('menu-warung.index')
                         ->with('success', 'Pembaruan data menu berhasil disimpan.');
    }

    /**
     * DESTROY: Menghapus baris data dari tabel basis data.
     */
    public function destroy(MenuWarung $menuWarung)
    {
        $menuWarung->delete();

        return redirect()->route('menu-warung.index')
                         ->with('success', 'Menu telah dihapus secara permanen.');
    }
}