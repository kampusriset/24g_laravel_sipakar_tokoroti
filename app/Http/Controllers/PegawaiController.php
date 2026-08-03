<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $pegawai = Pegawai::when($search, function ($query) use ($search) {
                $query->where('nama_pegawai', 'like', "%{$search}%")
                      ->orWhere('jabatan', 'like', "%{$search}%");
            })
            ->orderBy('id_pegawai', 'desc')
            ->paginate(10);

        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|max:100',
            'jabatan'      => 'required|max:100',
            'no_telepon'   => 'required|max:20',
            'alamat'       => 'required',
        ]);

        Pegawai::create([
            'nama_pegawai' => $request->nama_pegawai,
            'jabatan'      => $request->jabatan,
            'no_telepon'   => $request->no_telepon,
            'alamat'       => $request->alamat,
        ]);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama_pegawai' => 'required|max:100',
            'jabatan'      => 'required|max:100',
            'no_telepon'   => 'required|max:20',
            'alamat'       => 'required',
        ]);

        $pegawai->update([
            'nama_pegawai' => $request->nama_pegawai,
            'jabatan'      => $request->jabatan,
            'no_telepon'   => $request->no_telepon,
            'alamat'       => $request->alamat,
        ]);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diubah.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}