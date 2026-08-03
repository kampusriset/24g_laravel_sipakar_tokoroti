@extends('layouts.admin')

@section('title', 'Tambah Stok Produk')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl shadow-lg p-8">

        <h2 class="text-2xl font-bold text-slate-700 mb-6">
            Tambah Stok Produk
        </h2>

        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stok.store') }}" method="POST">

            @csrf

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-slate-700">
                    Produk
                </label>

                <select
                    name="id_produk"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">-- Pilih Produk --</option>

                    @foreach($produk as $item)

                        <option
                            value="{{ $item->id_produk }}"
                            {{ old('id_produk') == $item->id_produk ? 'selected' : '' }}>

                            {{ $item->nama_produk }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-slate-700">
                    Jumlah Stok
                </label>

                <input
                    type="number"
                    name="jumlah_stok"
                    min="0"
                    value="{{ old('jumlah_stok') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-8">
                <label class="block mb-2 font-semibold text-slate-700">
                    Tanggal Update
                </label>

                <input
                    type="date"
                    name="tanggal_update"
                    value="{{ old('tanggal_update', date('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">

                    Simpan

                </button>

                <a
                    href="{{ route('stok.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg shadow">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection