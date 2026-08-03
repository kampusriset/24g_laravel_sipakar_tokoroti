<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokProduk;
use Illuminate\Http\Request;

class StokProdukController extends Controller
{
    /**
     * Menampilkan daftar stok.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $stok = StokProduk::with('produk')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('produk', function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('stok.index', compact('stok'));
    }

    /**
     * Form tambah stok.
     */
    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();

        return view('stok.create', compact('produk'));
    }

    /**
     * Simpan data stok.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_produk'       => 'required|exists:produk,id_produk',
            'jumlah_stok'     => 'required|integer|min:0',
            'tanggal_update'  => 'required|date',
        ]);

        $stok = StokProduk::create([
            'id_produk'      => $request->id_produk,
            'jumlah_stok'    => $request->jumlah_stok,
            'tanggal_update' => $request->tanggal_update,
        ]);

        // Update stok pada tabel produk
        $stok->produk->update([
            'stok' => $request->jumlah_stok
        ]);

        return redirect()
            ->route('stok.index')
            ->with('success', 'Data stok berhasil ditambahkan.');
    }

    /**
     * Form edit stok.
     */
    public function edit(StokProduk $stok)
    {
        $produk = Produk::orderBy('nama_produk')->get();

        return view('stok.edit', compact('stok', 'produk'));
    }

    /**
     * Update data stok.
     */
    public function update(Request $request, StokProduk $stok)
    {
        $request->validate([
            'id_produk'       => 'required|exists:produk,id_produk',
            'jumlah_stok'     => 'required|integer|min:0',
            'tanggal_update'  => 'required|date',
        ]);

        $stok->update([
            'id_produk'      => $request->id_produk,
            'jumlah_stok'    => $request->jumlah_stok,
            'tanggal_update' => $request->tanggal_update,
        ]);

        // Update stok pada tabel produk
        $stok->produk->update([
            'stok' => $request->jumlah_stok
        ]);

        return redirect()
            ->route('stok.index')
            ->with('success', 'Data stok berhasil diperbarui.');
    }

    /**
     * Hapus data stok.
     */
    public function destroy(StokProduk $stok)
    {
        // Optional: stok produk direset menjadi 0
        $stok->produk->update([
            'stok' => 0
        ]);

        $stok->delete();

        return redirect()
            ->route('stok.index')
            ->with('success', 'Data stok berhasil dihapus.');
    }
}