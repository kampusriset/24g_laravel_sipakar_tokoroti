@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6">

    <div class="bg-blue-900 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
        <h3 class="text-lg font-semibold">
            🍞 Produk
        </h3>

        <p class="text-4xl font-bold mt-3">
            {{ $produk }}
        </p>
    </div>

    <div class="bg-blue-900 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
        <h3 class="text-lg font-semibold">
            📂 Kategori
        </h3>

        <p class="text-4xl font-bold mt-3">
            {{ $kategori }}
        </p>
    </div>

    <div class="bg-blue-900 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
        <h3 class="text-lg font-semibold">
            👨‍🍳 Pegawai
        </h3>

        <p class="text-4xl font-bold mt-3">
            {{ $pegawai }}
        </p>
    </div>

    <div class="bg-blue-900 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
        <h3 class="text-lg font-semibold">
            🛒 Transaksi
        </h3>

        <p class="text-4xl font-bold mt-3">
            {{ $transaksi }}
        </p>
    </div>

<div class="rounded-xl shadow-lg p-6 hover:shadow-xl transition"
     style="background:#16a34a;">
     
    <h3 class="text-lg font-semibold text-white">
        💰 Pendapatan
    </h3>

    <p class="text-3xl font-bold text-white mt-3">
        Rp {{ number_format($pendapatan, 0, ',', '.') }}
    </p>

</div>

</div>

<div class="bg-white rounded-xl shadow-lg p-8 mt-8">

    <h2 class="text-2xl font-bold text-slate-800 mb-4">
        Selamat Datang di Smart Bakery
    </h2>

    <p class="text-gray-600 leading-8">

        Dashboard ini menampilkan ringkasan data sistem Smart Bakery Management System.
        Gunakan menu di sebelah kiri untuk mengelola kategori produk, produk,
        pegawai, bahan baku, transaksi, dan pembayaran.

    </p>

</div>

@endsection