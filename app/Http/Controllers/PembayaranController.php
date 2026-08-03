<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('transaksi.pegawai')
            ->latest()
            ->paginate(10);

        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $transaksi = Transaksi::with('pegawai')
            ->where('status_transaksi', 'Pending')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return view('pembayaran.create', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksi,id_transaksi',
            'metode_pembayaran' => 'required',
            'jumlah_dibayar' => 'required|numeric|min:1',
        ]);

        $transaksi = Transaksi::findOrFail($request->id_transaksi);

        if ($request->jumlah_dibayar < $transaksi->total_bayar) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah pembayaran kurang dari total bayar.');
        }

        Pembayaran::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_dibayar' => $request->jumlah_dibayar,
            'jumlah_kembalian' => $request->jumlah_dibayar - $transaksi->total_bayar,
            'tanggal_pembayaran' => now()->toDateString(),
        ]);

        $transaksi->update([
            'status_transaksi' => 'Selesai',
        ]);

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with('transaksi.pegawai')
            ->findOrFail($id);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->delete();

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}