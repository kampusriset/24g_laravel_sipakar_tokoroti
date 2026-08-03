@extends('kasir.layouts.app')

@section('title','Pembayaran')

@section('content')

<div class="container-fluid">

    <div class="row">

        {{-- ================= DETAIL BELANJA ================= --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-cart-fill"></i>
                        Detail Belanja
                    </h4>
                </div>

                <div class="card-body">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                        <tr>
                            <th>Produk</th>
                            <th width="80">Qty</th>
                            <th width="170">Harga</th>
                            <th width="180">Subtotal</th>
                        </tr>

                        </thead>

                        <tbody>

                        @foreach($cart as $item)

                        <tr>

                            <td>{{ $item['nama_produk'] }}</td>

                            <td>{{ $item['qty'] }}</td>

                            <td>
                                Rp {{ number_format($item['harga'],0,',','.') }}
                            </td>

                            <td class="fw-bold">
                                Rp {{ number_format($item['subtotal'],0,',','.') }}
                            </td>

                        </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- ================= PEMBAYARAN ================= --}}
        <div class="col-lg-4">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white">

                    <h4 class="mb-0">
                        <i class="bi bi-cash-stack"></i>
                        Pembayaran
                    </h4>

                </div>

                <div class="card-body">

                    <div class="alert alert-success text-center">

                        <small>Total Bayar</small>

                        <h2 class="fw-bold mb-0">
                            Rp {{ number_format($total,0,',','.') }}
                        </h2>

                    </div>

                    <form
                        action="{{ route('kasir.pembayaran.store') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Metode Pembayaran
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Tunai"
                                readonly>

                            <input
                                type="hidden"
                                name="metode_pembayaran"
                                value="Tunai">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jumlah Dibayar
                            </label>

                            <input
                                type="number"
                                id="bayar"
                                name="jumlah_dibayar"
                                class="form-control form-control-lg"
                                min="{{ $total }}"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Kembalian
                            </label>

                            <input
                                type="text"
                                id="kembalian"
                                class="form-control form-control-lg fw-bold text-success"
                                value="Rp 0"
                                readonly>

                        </div>

                        <button
                            id="btnBayar"
                            class="btn btn-success btn-lg w-100"
                            disabled>

                            <i class="bi bi-check-circle"></i>

                            Proses Pembayaran

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const total = {{ $total }};

const bayar = document.getElementById('bayar');

const kembali = document.getElementById('kembalian');

const tombol = document.getElementById('btnBayar');

bayar.addEventListener('keyup', hitung);
bayar.addEventListener('change', hitung);

function rupiah(angka){

    return "Rp " + angka.toLocaleString('id-ID');

}

function hitung(){

    let uang = parseInt(bayar.value) || 0;

    let hasil = uang - total;

    if(hasil >= 0){

        kembali.value = rupiah(hasil);

        tombol.disabled = false;

    }else{

        kembali.value = "Uang kurang";

        tombol.disabled = true;

    }

}

</script>

@endsection