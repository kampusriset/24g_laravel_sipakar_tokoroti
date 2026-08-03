<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('kasir.cart.index', [
            'cart' => session('cart', []),
        ]);
    }

    public function add(Request $request, Produk $produk)
    {
        $stok = $produk->stokProduk?->jumlah_stok ?? 0;

        if ($stok <= 0) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$produk->id_produk])) {

            if ($cart[$produk->id_produk]['qty'] >= $stok) {
                return back()->with('error', 'Jumlah melebihi stok.');
            }

            $cart[$produk->id_produk]['qty']++;

            $cart[$produk->id_produk]['subtotal'] =
                $cart[$produk->id_produk]['qty'] *
                $cart[$produk->id_produk]['harga'];

        } else {

            $cart[$produk->id_produk] = [
                'id_produk'   => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga'       => $produk->harga_jual,
                'qty'         => 1,
                'subtotal'    => $produk->harga_jual,
            ];
        }

       session()->put('cart', $cart);

        return redirect()
            ->route('kasir.transaksi')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function increase(Produk $produk)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$produk->id_produk])) {
            return back();
        }

        $stok = $produk->stokProduk?->jumlah_stok ?? 0;

        if ($cart[$produk->id_produk]['qty'] >= $stok) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart[$produk->id_produk]['qty']++;

        $cart[$produk->id_produk]['subtotal'] =
            $cart[$produk->id_produk]['qty'] *
            $cart[$produk->id_produk]['harga'];

        session()->put('cart', $cart);

        return back();
    }

    public function decrease(Produk $produk)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$produk->id_produk])) {
            return back();
        }

        if ($cart[$produk->id_produk]['qty'] > 1) {

            $cart[$produk->id_produk]['qty']--;

            $cart[$produk->id_produk]['subtotal'] =
                $cart[$produk->id_produk]['qty'] *
                $cart[$produk->id_produk]['harga'];

        } else {

            unset($cart[$produk->id_produk]);

        }

        session()->put('cart', $cart);

        return back();
    }

    /**
     * Hapus produk dari keranjang.
     */
    public function remove(Produk $produk)
    {
        $cart = session()->get('cart', []);

        unset($cart[$produk->id_produk]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    /**
     * Alias delete (agar route tetap berjalan jika dipanggil).
     */
    public function delete(Produk $produk)
    {
        return $this->remove($produk);
    }

    /**
     * Kosongkan keranjang.
     */
    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}