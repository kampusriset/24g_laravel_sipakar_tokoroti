<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pegawai;
use App\Models\Produk;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $transaksi = Transaksi::with('pegawai')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('pegawai', function ($q) use ($search) {
                    $q->where('nama_pegawai', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pegawai = Pegawai::orderBy('nama_pegawai')->get();
        $produk = Produk::orderBy('nama_produk')->get();

        return view('transaksi.create', compact('pegawai', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_produk' => 'required|array|min:1',
            'id_produk.*' => 'required|exists:produk,id_produk',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            $transaksi = Transaksi::create([
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'id_pegawai' => $request->id_pegawai,
                'total_bayar' => 0,
                'status_transaksi' => 'Pending',
            ]);

            $total = 0;

            foreach ($request->id_produk as $index => $idProduk) {

                $produk = Produk::findOrFail($idProduk);

                $jumlah = $request->jumlah[$index];

                $subtotal = $produk->harga_jual * $jumlah;

                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $produk->harga_jual,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $transaksi->update([
                'total_bayar' => $total,
            ]);

            DB::commit();

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Transaksi berhasil disimpan.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaksi = Transaksi::with([
            'pegawai',
            'detailTransaksi.produk'
        ])->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        //
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        //
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            DetailTransaksi::where('id_transaksi', $id)->delete();

            Transaksi::findOrFail($id)->delete();

            DB::commit();

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Data transaksi berhasil dihapus.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    public function exportExcel()
    {
        return Excel::download(
            new TransaksiExport,
            'Data_Transaksi.xlsx'
        );
    }

    public function exportPdf()
{
    $transaksi = Transaksi::with('pegawai')->get();

    $pdf = Pdf::loadView('transaksi.pdf', compact('transaksi'));

    return $pdf->download('laporan-transaksi.pdf');
}
}