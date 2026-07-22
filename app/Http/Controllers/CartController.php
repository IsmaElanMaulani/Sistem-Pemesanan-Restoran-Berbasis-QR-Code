<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return response()->json([
            'cart' => session('cart', []),
            'total' => $this->getCartTotal()
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'qty' => 'required|integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        if ($menu->stok < $request->qty) {
            return response()->json(['error' => 'Stok menu tidak mencukupi.'], 422);
        }

        $cart = session('cart', []);

        if (isset($cart[$menu->id])) {
            $newQty = $cart[$menu->id]['qty'] + $request->qty;
            if ($menu->stok < $newQty) {
                return response()->json(['error' => 'Stok menu tidak mencukupi.'], 422);
            }
            $cart[$menu->id]['qty'] = $newQty;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'nama' => $menu->nama_menu,
                'harga' => $menu->harga,
                'foto' => $menu->foto,
                'qty' => $request->qty,
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan ke keranjang.',
            'cart' => $cart,
            'total' => $this->getCartTotal()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'qty' => 'required|integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        if ($menu->stok < $request->qty) {
            return response()->json(['error' => 'Stok menu tidak mencukupi.'], 422);
        }

        $cart = session('cart', []);

        if (isset($cart[$request->menu_id])) {
            $cart[$request->menu_id]['qty'] = $request->qty;
            session(['cart' => $cart]);
        }

        return response()->json([
            'message' => 'Keranjang berhasil diperbarui.',
            'cart' => $cart,
            'total' => $this->getCartTotal()
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
        ]);

        $cart = session('cart', []);

        if (isset($cart[$request->menu_id])) {
            unset($cart[$request->menu_id]);
            session(['cart' => $cart]);
        }

        return response()->json([
            'message' => 'Menu berhasil dihapus dari keranjang.',
            'cart' => $cart,
            'total' => $this->getCartTotal()
        ]);
    }

    protected function getCartTotal()
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }
        return $total;
    }
}
