<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransaksiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Transaksi::with('pegawai')
            ->get()
            ->map(function ($item) {
                return [
                    'ID Transaksi' => $item->id_transaksi,
                    'Tanggal' => $item->tanggal_transaksi,
                    'Pegawai' => $item->pegawai->nama_pegawai,
                    'Total Bayar' => $item->total_bayar,
                    'Status' => $item->status_transaksi,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Tanggal',
            'Pegawai',
            'Total Bayar',
            'Status',
        ];
    }
}