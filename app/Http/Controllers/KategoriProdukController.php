<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    /**
     * Menampilkan semua kategori
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $kategori = KategoriProduk::when($search, function ($query) use ($search) {
            $query->where('nama_kategori', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(5);

        return view('kategori.index', compact('kategori'));
    }

    /**
     * Form tambah kategori
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Simpan kategori
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'deskripsi_kategori' => 'nullable'
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi_kategori' => $request->deskripsi_kategori
        ]);

        return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Tidak digunakan
     */
    public function show(KategoriProduk $kategori)
    {
        //
    }

    /**
     * Form edit
     */
    public function edit(KategoriProduk $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update data
     */
    public function update(Request $request, KategoriProduk $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'deskripsi_kategori' => 'nullable'
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi_kategori' => $request->deskripsi_kategori
        ]);

        return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori berhasil diupdate.');
    }

    /**
     * Hapus data
     */
    public function destroy(KategoriProduk $kategori)
    {
        $kategori->delete();

        return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori berhasil dihapus.');
    }
}