@extends('kasir.layouts.app')

@section('title','Riwayat Transaksi')

@section('content')

@php

$totalPendapatan = $transaksi->sum('total_bayar');
$totalTransaksi = $transaksi->count();
$kasirAktif = $transaksi->pluck('id_pegawai')->unique()->count();

@endphp

<div class="container-fluid">

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif

<div class="row g-4 mb-4">

    <div class="col-lg-4">

        <div class="card summary-card bg-primary">

            <div class="card-body">

                <small>Total Transaksi</small>

                <h2>

                    {{ $totalTransaksi }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card summary-card bg-success">

            <div class="card-body">

                <small>Total Pendapatan</small>

                <h2>

                    Rp {{ number_format($totalPendapatan,0,',','.') }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card summary-card bg-warning text-dark">

            <div class="card-body">

                <small>Kasir Aktif</small>

                <h2>

                    {{ $kasirAktif }}

                </h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-primary text-white rounded-top-4">

<div class="d-flex justify-content-between align-items-center">

<h3 class="mb-0">

<i class="bi bi-clock-history"></i>

Riwayat Transaksi

</h3>

<span class="badge bg-light text-dark fs-6">

{{ $transaksi->count() }} Data

</span>

</div>

</div>

<div class="card-body">

<div class="row mb-4">

<div class="col-md-4 ms-auto">

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-search"></i>

</span>

<input
type="text"
id="searchHistory"
class="form-control"
placeholder="Cari transaksi...">

</div>

</div>

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle"
id="tableHistory">

<thead class="table-light">

<tr>

<th width="70">No</th>

<th>Tanggal</th>

<th>Kasir</th>

<th>Total</th>

<th>Dibayar</th>

<th>Kembali</th>

<th>Status</th>

<th width="90">Detail</th>

</tr>

</thead>

<tbody>
    @forelse($transaksi as $item)

<tr class="history-row">

    <td>
        {{ $loop->iteration }}
    </td>

    <td>
        {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y H:i') }}
    </td>

    <td>
        <strong>
            {{ optional($item->pegawai)->nama_pegawai ?? '-' }}
        </strong>
    </td>

    <td class="text-success fw-bold">
        Rp {{ number_format($item->total_bayar,0,',','.') }}
    </td>

    <td>
        Rp {{ number_format($item->jumlah_dibayar,0,',','.') }}
    </td>

    <td class="text-primary fw-bold">
        Rp {{ number_format($item->kembalian,0,',','.') }}
    </td>

    <td>

        @if($item->status_transaksi=='Selesai')

            <span class="badge bg-success badge-status">
                <i class="bi bi-check-circle"></i>
                Selesai
            </span>

        @elseif($item->status_transaksi=='Pending')

            <span class="badge bg-warning text-dark badge-status">
                Pending
            </span>

        @else

            <span class="badge bg-danger badge-status">
                Dibatalkan
            </span>

        @endif

    </td>

    <td class="text-center">

        <button
            type="button"
            class="btn btn-primary btn-sm btn-detail"
            data-target="detail{{ $item->id_transaksi }}">

            <i class="bi bi-eye"></i>

        </button>

    </td>

</tr>

<tr
    id="detail{{ $item->id_transaksi }}"
    class="detail-row"
    style="display:none;">

    <td colspan="8">

        <div class="detail-box">

            <h6 class="fw-bold mb-3">

                Detail Produk

            </h6>

            <table class="table table-bordered table-sm">

                <thead class="table-light">

                <tr>

                    <th>Produk</th>

                    <th width="100">
                        Qty
                    </th>

                    <th width="170">
                        Harga
                    </th>

                    <th width="170">
                        Subtotal
                    </th>

                </tr>

                </thead>

                <tbody>

                @foreach($item->detailTransaksi as $detail)

                <tr>

                    <td>

                        {{ optional($detail->produk)->nama_produk }}

                    </td>

                    <td>

                        {{ $detail->jumlah }}

                    </td>

                    <td>

                        Rp {{ number_format($detail->harga_satuan,0,',','.') }}

                    </td>

                    <td class="fw-bold">

                        Rp {{ number_format($detail->subtotal,0,',','.') }}

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

            <div class="row mt-3">

                <div class="col-md-4 ms-auto">

                    <table class="table table-borderless mb-0">

                        <tr>

                            <th>Total</th>

                            <td class="text-end fw-bold text-success">

                                Rp {{ number_format($item->total_bayar,0,',','.') }}

                            </td>

                        </tr>

                        <tr>

                            <th>Dibayar</th>

                            <td class="text-end">

                                Rp {{ number_format($item->jumlah_dibayar,0,',','.') }}

                            </td>

                        </tr>

                        <tr>

                            <th>Kembalian</th>

                            <td class="text-end text-primary fw-bold">

                                Rp {{ number_format($item->kembalian,0,',','.') }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="8" class="text-center py-5 text-muted">

        <i class="bi bi-receipt display-4"></i>

        <br><br>

        Belum ada transaksi.

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</div>
@endsection

@push('styles')

<style>

.summary-card{
    border:none;
    border-radius:18px;
    color:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.summary-card h2{
    margin-top:8px;
    font-size:40px;
    font-weight:700;
}

.card{
    border-radius:18px;
}

.table thead th{
    border:none;
    font-weight:700;
    background:#f8f9fa;
}

.table tbody tr:hover{
    background:#fafafa;
}

.detail-row{
    background:#f8f9fa;
}

.detail-box{
    background:#fff;
    border:1px solid #eee;
    border-radius:15px;
    padding:20px;
}

.badge-status{
    font-size:13px;
    padding:7px 12px;
    border-radius:30px;
}

.btn-detail{
    width:42px;
    height:42px;
    border-radius:50%;
}

#searchHistory{
    border-radius:10px;
}

.table td,
.table th{
    vertical-align:middle;
}

</style>

@endpush

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded',function(){

    // ==========================
    // SEARCH
    // ==========================

    let search=document.getElementById('searchHistory');

    if(search){

        search.addEventListener('keyup',function(){

            let keyword=this.value.toLowerCase();

            document.querySelectorAll('.history-row').forEach(function(row){

                row.style.display=row.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';

            });

        });

    }

    // ==========================
    // DETAIL
    // ==========================

    document.querySelectorAll('.btn-detail').forEach(function(btn){

        btn.addEventListener('click',function(){

            let target=document.getElementById(
                this.dataset.target
            );

            if(target.style.display=="none"){

                target.style.display="table-row";

            }else{

                target.style.display="none";

            }

        });

    });

});

</script>

@endpush