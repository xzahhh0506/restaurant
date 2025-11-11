<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- PENTING: Import Storage facade

class MenuController extends Controller
{
    /**
     * Menampilkan halaman daftar semua menu.
     * INI FUNGSI YANG HILANG DAN MENYEBABKAN ERROR.
     */
    public function index()
    {
        // Mengambil semua data menu, diurutkan dari yang terbaru
        $menus = Menu::latest()->paginate(12); // Paginate 12 item per halaman
        return view('menu.index', compact('menus'));
    }

    /**
     * Menampilkan form untuk membuat menu baru.
     */
    public function create()
    {
        return view('menu.create');
    }

    /**
     * Menyimpan menu baru ke dalam database, termasuk gambar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namamenu' => 'required|string|max:255|unique:menu,namamenu',
            'harga' => 'required|integer|min:0',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('menu-images', 'public');
            $data['gambar'] = $path;
        }

        Menu::create($data);
        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit menu.
     * Catatan: Model 'Menu' akan otomatis ditemukan oleh Laravel (Route Model Binding).
     */
    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    /**
     * Memperbarui data menu di database, termasuk gambar.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            // Rule 'unique' di sini perlu mengabaikan data yang sedang diedit
            'namamenu' => 'required|string|max:255|unique:menu,namamenu,' . $menu->idmenu . ',idmenu',
            'harga' => 'required|integer|min:0',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $path = $request->file('gambar')->store('menu-images', 'public');
            $data['gambar'] = $path;
        }

        $menu->update($data);
        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Menghapus data menu dari database.
     */
    public function destroy(Menu $menu)
    {
        // Hapus gambar terkait sebelum menghapus data dari database
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}