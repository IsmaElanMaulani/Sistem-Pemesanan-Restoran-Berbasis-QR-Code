<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class AdminKategoriController extends Controller
{
    public function index()
    {
        $categories = KategoriMenu::withCount('menu')->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriMenu::create($request->all());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category = KategoriMenu::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = KategoriMenu::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori menu berhasil dihapus.');
    }
}
