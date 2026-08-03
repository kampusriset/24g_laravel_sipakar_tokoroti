<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanPenjualanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected $tanggalAwal;
    protected $tanggalAkhir;
    protected $no = 1;

    public function __construct($tanggalAwal = null, $tanggalAkhir = null)
    {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        return Transaksi::with('pegawai')
            ->when(
                $this->tanggalAwal,
                fn ($q) => $q->whereDate(
                    'tanggal_transaksi',
                    '>=',
                    $this->tanggalAwal
                )
            )
            ->when(
                $this->tanggalAkhir,
                fn ($q) => $q->whereDate(
                    'tanggal_transaksi',
                    '<=',
                    $this->tanggalAkhir
                )
            )
            ->orderBy('tanggal_transaksi')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Kasir',
            'Total Bayar',
            'Status',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $this->no++,
            $transaksi->tanggal_transaksi,
            $transaksi->pegawai->nama_pegawai ?? '-',
            $transaksi->total_bayar,
            $transaksi->status_transaksi,
        ];
    }
}