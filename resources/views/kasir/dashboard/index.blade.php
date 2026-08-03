@extends('kasir.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Welcome --}}
    <div class="card border-0 shadow-lg mb-4 text-white"
         style="background:linear-gradient(135deg,#ff9800,#ff6f00);border-radius:20px;">

        <div class="card-body p-4">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2 class="fw-bold">
                        Halo, {{ auth()->user()->name }} 👋
                    </h2>

                    <p class="mb-2 fs-5">
                        Selamat datang di Sistem Kasir Smart Bakery
                    </p>

                    <small>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </small>

                </div>

                <div class="col-md-4 text-end">

                    <i class="bi bi-shop"
                       style="font-size:90px;opacity:.25;"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Statistik --}}
    <div class="row g-4">

        <div class="col-lg-3">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Pendapatan Hari Ini
                            </small>

                            <h3 class="fw-bold text-success mt-2">
                                Rp {{ number_format($pendapatanHariIni,0,',','.') }}
                            </h3>

                        </div>

                        <div>

                            <i class="bi bi-cash-stack text-success"
                               style="font-size:45px"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Transaksi Hari Ini
                            </small>

                            <h3 class="fw-bold text-primary mt-2">
                                {{ $transaksiHariIni }}
                            </h3>

                        </div>

                        <i class="bi bi-receipt text-primary"
                           style="font-size:45px"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Total Produk
                            </small>

                            <h3 class="fw-bold mt-2">
                                {{ $totalProduk }}
                            </h3>

                        </div>

                        <i class="bi bi-basket text-warning"
                           style="font-size:45px"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Stok Menipis
                            </small>

                            <h3 class="fw-bold text-danger mt-2">
                                {{ $stokMenipis }}
                            </h3>

                        </div>

                        <i class="bi bi-exclamation-triangle text-danger"
                           style="font-size:45px"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Grafik --}}
    <div class="card border-0 shadow mt-4">

        <div class="card-header bg-white">

            <h5 class="mb-0">
                Grafik Penjualan 7 Hari Terakhir
            </h5>

        </div>

        <div class="card-body">

            <canvas id="salesChart" height="90"></canvas>

        </div>

    </div>

    <div class="row mt-4">

        {{-- Transaksi --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Transaksi Terbaru
                    </h5>

                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>

                        <tr>

                            <th>ID</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($transaksiTerbaru as $trx)

                            <tr>

                                <td>#{{ $trx->id_transaksi }}</td>

                                <td>
                                    {{ optional($trx->pegawai)->nama_pegawai }}
                                </td>

                                <td>

                                    Rp {{ number_format($trx->total_bayar,0,',','.') }}

                                </td>

                                <td>

                                    <span class="badge bg-success">

                                        {{ $trx->status_transaksi }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">

                                    Belum ada transaksi.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Quick Menu --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Menu Cepat
                    </h5>

                </div>

                <div class="card-body d-grid gap-3">

                    <a href="{{ route('kasir.transaksi') }}"
                       class="btn btn-warning">

                        <i class="bi bi-cart-fill"></i>

                        Transaksi Baru

                    </a>

                    <a href="{{ route('kasir.riwayat') }}"
                       class="btn btn-primary">

                        <i class="bi bi-clock-history"></i>

                        Riwayat

                    </a>

                    <a href="{{ route('kasir.rekomendasi') }}"
                       class="btn btn-success">

                        <i class="bi bi-robot"></i>

                        AI Rekomendasi

                    </a>

                </div>

            </div>

            <div class="card border-0 shadow mt-4">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        ⚠️ Produk Stok Menipis

                    </h5>

                </div>

                <div class="card-body">

                    @forelse($stokHabis as $stok)

                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                {{ $stok->produk->nama_produk }}

                            </span>

                            <span class="badge bg-danger">

                                {{ $stok->jumlah_stok }}

                            </span>

                        </div>

                    @empty

                        <div class="text-success">

                            Semua stok aman.

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx=document.getElementById('salesChart');

new Chart(ctx,{

type:'line',

data:{

labels:[
@foreach($grafik as $g)
'{{ $g['tanggal'] }}',
@endforeach
],

datasets:[{

label:'Penjualan',

data:[
@foreach($grafik as $g)
{{ $g['total'] }},
@endforeach
],

borderWidth:3,

fill:true,

tension:.4

}]

},

options:{

responsive:true,

plugins:{
legend:{
display:false
}
}

}

});

</script>

@endpush