@extends('kasir.layouts.app')

@section('title','Transaksi')

@section('content')

@php
$cart = session('cart', []);
$total = collect($cart)->sum('subtotal');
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    <div class="row">

        <!-- ==========================
                DAFTAR PRODUK
        =========================== -->

        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header bg-primary text-white rounded-top-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <h3 class="mb-0">

                            <i class="bi bi-bag-fill"></i>

                            Daftar Produk

                        </h3>

                        <span class="badge bg-light text-dark fs-6">

                            {{ $produk->count() }} Produk

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div class="input-group mb-4">

                        <span class="input-group-text">

                            <i class="bi bi-search"></i>

                        </span>

                        <input
                            id="search"
                            type="text"
                            class="form-control"
                            placeholder="Cari produk...">

                    </div>

                    <div class="row g-4">

                        @foreach($produk as $item)

                        <div class="col-md-6 col-xl-4 product-item">

                            <div class="card product-card border-0 shadow-sm h-100">

                                @if($item->gambar)

                                    <img
                                        src="{{ asset('storage/'.$item->gambar) }}"
                                        class="product-image">

                                @else

                                    <div class="product-placeholder">

                                        🥖

                                    </div>

                                @endif

                                <div class="card-body d-flex flex-column">

                                    <small class="text-secondary">

                                        {{ strtoupper($item->kategori->nama_kategori ?? '-') }}

                                    </small>

                                    <h5 class="fw-bold mt-2">

                                        {{ strtoupper($item->nama_produk) }}

                                    </h5>

                                    <div class="my-2">

                                        <span class="badge bg-success fs-6">

                                            Rp {{ number_format($item->harga_jual,0,',','.') }}

                                        </span>

                                    </div>

                                    <div class="mb-3">

                                        @php
                                            $stok = $item->stokProduk->jumlah_stok ?? 0;
                                        @endphp

                                        @if($stok <= 0)

                                            <span class="badge bg-danger">

                                                Stok Habis

                                            </span>

                                        @elseif($stok <= 5)

                                            <span class="badge bg-warning text-dark">

                                                Stok : {{ $stok }}

                                            </span>

                                        @else

                                            <span class="badge bg-info text-dark">

                                                Stok : {{ $stok }}

                                            </span>

                                        @endif

                                    </div>

                                    <div class="mt-auto">

                                        @if($stok > 0)

                                        <form
                                            action="{{ route('kasir.cart.add',$item) }}"
                                            method="POST">

                                            @csrf

                                            <button
                                                class="btn btn-primary w-100">

                                                <i class="bi bi-cart-plus"></i>

                                                Tambah

                                            </button>

                                        </form>

                                        @else

                                            <button
                                                disabled
                                                class="btn btn-secondary w-100">

                                                Habis

                                            </button>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

                {{-- ==========================
                KERANJANG
        =========================== --}}

        <div class="col-lg-4">

<div class="card border-0 shadow rounded-4 cart-sidebar">
                <div class="card-header bg-success text-white rounded-top-4">

                    <h3 class="mb-0">

                        <i class="bi bi-cart-fill"></i>

                        Keranjang

                    </h3>

                </div>

                <div class="card-body">

                    @forelse($cart as $item)

                        <div class="cart-item">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="fw-bold mb-1">

                                        {{ $item['nama_produk'] }}

                                    </h6>

                                    <small class="text-muted">

                                        Rp {{ number_format($item['harga'],0,',','.') }}

                                    </small>

                                </div>

                                <form
                                    action="{{ route('kasir.cart.remove',$item['id_produk']) }}"
                                    method="POST">

                                    @csrf

                                    <button
                                        class="btn btn-sm btn-outline-danger">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">

                                <div class="d-flex align-items-center gap-2">

                                    {{-- Minus --}}
                                    <form
                                        action="{{ route('kasir.cart.decrease',$item['id_produk']) }}"
                                        method="POST">

                                        @csrf

                                        <button
                                            class="btn btn-outline-danger btn-sm">

                                            <i class="bi bi-dash"></i>

                                        </button>

                                    </form>

                                    <span class="fw-bold fs-5">

                                        {{ $item['qty'] }}

                                    </span>

                                    {{-- Plus --}}
                                    <form
                                        action="{{ route('kasir.cart.increase',$item['id_produk']) }}"
                                        method="POST">

                                        @csrf

                                        <button
                                            class="btn btn-outline-success btn-sm">

                                            <i class="bi bi-plus"></i>

                                        </button>

                                    </form>

                                </div>

                                <strong class="text-success">

                                    Rp {{ number_format($item['subtotal'],0,',','.') }}

                                </strong>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <i class="bi bi-cart-x display-3 text-secondary"></i>

                            <p class="mt-3 text-muted">

                                Keranjang masih kosong

                            </p>

                        </div>

                    @endforelse

                </div>

                <div class="card-footer bg-white rounded-bottom-4">

                    <div class="d-flex justify-content-between mb-3">

                        <span class="fw-bold fs-5">

                            Total

                        </span>

                        <span class="fw-bold fs-4 text-success">

                            Rp {{ number_format($total,0,',','.') }}

                        </span>

                    </div>

                    @if(count($cart))

                        <form
                            action="{{ route('kasir.cart.clear') }}"
                            method="POST">

                            @csrf

                            <button
                                class="btn btn-outline-danger w-100 mb-2">

                                <i class="bi bi-trash"></i>

                                Kosongkan Keranjang

                            </button>

                        </form>

                        <a
                            href="{{ route('kasir.pembayaran') }}"
                            class="btn btn-success w-100">

                            <i class="bi bi-credit-card"></i>

                            Lanjut Pembayaran

                        </a>

                    @else

                        <button
                            class="btn btn-success w-100"
                            disabled>

                            <i class="bi bi-credit-card"></i>

                            Lanjut Pembayaran

                        </button>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
@push('styles')

<style>

.product-card{
    transition:.3s;
    border-radius:18px;
    overflow:hidden;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.15)!important;
}

.product-image{
    width:100%;
    height:190px;
    object-fit:cover;
}

.product-placeholder{
    height:190px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f8f9fa;
    font-size:70px;
}

.cart-item{
    border:1px solid #eee;
    border-radius:15px;
    padding:15px;
    margin-bottom:15px;
    transition:.2s;
}

.cart-item:hover{
    background:#fafafa;
}

.card-header{
    border:none;
}

.card-footer{
    border:none;
}

.btn{
    border-radius:10px;
}

.badge{
    font-size:.85rem;
}

.sticky-top{
    top:20px;
}

</style>

@endpush
@push('scripts')

<script>

document.getElementById('search').addEventListener('keyup', function () {

    let keyword = this.value.toLowerCase();

    document.querySelectorAll('.product-item').forEach(function(item){

        let nama = item.querySelector('h5').innerText.toLowerCase();

        let kategori = item.querySelector('small').innerText.toLowerCase();

        if(
            nama.includes(keyword) ||
            kategori.includes(keyword)
        ){

            item.style.display = "";

        }else{

            item.style.display = "none";

        }

    });

});

</script>

@endpush