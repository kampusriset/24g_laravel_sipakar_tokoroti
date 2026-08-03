<?php

namespace App\Filament\Pages;

use App\Exports\LaporanPenjualanExport;
use App\Models\Transaksi;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Page;
use Maatwebsite\Excel\Facades\Excel;
use UnitEnum;

class LaporanPenjualan extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Penjualan';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Laporan Penjualan';

    protected string $view = 'filament.pages.laporan-penjualan';

    public ?string $tanggalAwal = null;

    public ?string $tanggalAkhir = null;

    public function mount(): void
    {
        $this->tanggalAwal = now()->startOfMonth()->toDateString();
        $this->tanggalAkhir = now()->toDateString();
    }

    public function filter(): void
    {
        // Livewire otomatis refresh
    }

    public function getTransaksi()
    {
        return Transaksi::with('pegawai')
            ->when(
                $this->tanggalAwal,
                fn ($query) => $query->whereDate(
                    'tanggal_transaksi',
                    '>=',
                    $this->tanggalAwal
                )
            )
            ->when(
                $this->tanggalAkhir,
                fn ($query) => $query->whereDate(
                    'tanggal_transaksi',
                    '<=',
                    $this->tanggalAkhir
                )
            )
            ->latest('tanggal_transaksi')
            ->get();
    }

    public function getTotalTransaksi(): int
    {
        return $this->getTransaksi()->count();
    }

    public function getTotalPendapatan(): float
    {
        return (float) $this->getTransaksi()->sum('total_bayar');
    }

    public function exportExcel()
    {
        return Excel::download(
            new LaporanPenjualanExport(
                $this->tanggalAwal,
                $this->tanggalAkhir
            ),
            'laporan-penjualan.xlsx'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.laporan-penjualan', [
            'transaksi' => $this->getTransaksi(),
            'totalTransaksi' => $this->getTotalTransaksi(),
            'totalPendapatan' => $this->getTotalPendapatan(),
            'tanggalAwal' => $this->tanggalAwal,
            'tanggalAkhir' => $this->tanggalAkhir,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'laporan-penjualan.pdf'
        );
    }
}