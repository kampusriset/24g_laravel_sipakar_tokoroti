<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $bahan = BahanBaku::when($search, function ($query, $search) {
            return $query->where('nama_bahan', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('bahan-baku.index', compact('bahan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bahan-baku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|max:100',
            'satuan'     => 'required|max:50',
            'stok'       => 'required|integer|min:0',
        ]);

        BahanBaku::create($request->all());

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BahanBaku $bahanBaku)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        return view('bahan-baku.edit', compact('bahan'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan' => 'required|max:100',
            'satuan'     => 'required|max:50',
            'stok'       => 'required|integer|min:0',
        ]);

        $bahan = BahanBaku::findOrFail($id);

        $bahan->update($request->all());

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $bahan->delete();

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil dihapus.');
    }
}