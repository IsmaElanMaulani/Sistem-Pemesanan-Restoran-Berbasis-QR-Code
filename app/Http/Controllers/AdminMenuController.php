<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategori')->get();
        $categories = KategoriMenu::all();
        return view('admin.menu.index', compact('menus', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_menu_id' => 'required|exists:kategori_menu,id',
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'is_preorder' => 'nullable|boolean',
        ]);

        $data = $request->all();
        $data['is_preorder'] = $request->has('is_preorder');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $filename);
            $data['foto'] = 'uploads/menu/' . $filename;
        }

        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_menu_id' => 'required|exists:kategori_menu,id',
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'is_preorder' => 'nullable|boolean',
        ]);

        $menu = Menu::findOrFail($id);
        $data = $request->all();
        $data['is_preorder'] = $request->has('is_preorder');

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($menu->foto && file_exists(public_path($menu->foto))) {
                @unlink(public_path($menu->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $filename);
            $data['foto'] = 'uploads/menu/' . $filename;
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        if ($menu->foto && file_exists(public_path($menu->foto))) {
            @unlink(public_path($menu->foto));
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
