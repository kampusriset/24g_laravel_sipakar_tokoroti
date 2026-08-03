@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<div class="bg-white rounded-xl shadow-lg p-6">

    <h2 class="text-2xl font-bold text-slate-700 mb-6">
        Tambah Produk
    </h2>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-2 gap-6">

            {{-- Kategori --}}
            <div>
                <label class="font-semibold">Kategori</label>

                <select name="id_kategori" class="w-full border rounded-lg p-3 mt-2">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategori as $item)

                        <option value="{{ $item->id_kategori }}"
                            {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>

                    @endforeach

                </select>

                @error('id_kategori')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            {{-- Nama Produk --}}
            <div>

                <label class="font-semibold">Nama Produk</label>

                <input
                    type="text"
                    name="nama_produk"
                    value="{{ old('nama_produk') }}"
                    class="w-full border rounded-lg p-3 mt-2">

                @error('nama_produk')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            {{-- Harga --}}
            <div>

                <label class="font-semibold">Harga Jual</label>

                <input
                    type="number"
                    name="harga_jual"
                    value="{{ old('harga_jual') }}"
                    class="w-full border rounded-lg p-3 mt-2">

                @error('harga_jual')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

        </div>

        {{-- Deskripsi --}}
        <div class="mt-6">

            <label class="font-semibold">Deskripsi</label>

            <textarea
                name="deskripsi"
                rows="5"
                class="w-full border rounded-lg p-3 mt-2">{{ old('deskripsi') }}</textarea>

        </div>

        {{-- Upload Gambar --}}
        <div class="mt-6">

            <label class="font-semibold">Gambar Produk</label>

            <input
                type="file"
                name="gambar"
                class="w-full border rounded-lg p-3 mt-2">

            @error('gambar')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        <div class="mt-8 flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Simpan

            </button>

            <a href="{{ route('produk.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection