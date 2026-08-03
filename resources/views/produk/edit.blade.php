@extends('layouts.admin')

@section('title','Edit Produk')

@section('content')

<div class="bg-white rounded-xl shadow-lg p-8">

    <h2 class="text-2xl font-bold mb-6">
        Edit Produk
    </h2>

    <form action="{{ route('produk.update',$produk->id_produk) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Kategori --}}
            <div>

                <label class="font-semibold">
                    Kategori
                </label>

                <select
                    name="id_kategori"
                    class="w-full border rounded-lg p-3 mt-2">

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id_kategori }}"
                            {{ old('id_kategori',$produk->id_kategori) == $item->id_kategori ? 'selected' : '' }}>

                            {{ $item->nama_kategori }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Nama Produk --}}
            <div>

                <label class="font-semibold">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="nama_produk"
                    value="{{ old('nama_produk',$produk->nama_produk) }}"
                    class="w-full border rounded-lg p-3 mt-2">

            </div>

            {{-- Harga --}}
            <div>

                <label class="font-semibold">
                    Harga Jual
                </label>

                <input
                    type="number"
                    name="harga_jual"
                    value="{{ old('harga_jual',$produk->harga_jual) }}"
                    class="w-full border rounded-lg p-3 mt-2">

            </div>

        </div>

        {{-- Deskripsi --}}
        <div class="mt-5">

            <label class="font-semibold">
                Deskripsi
            </label>

            <textarea
                name="deskripsi"
                rows="4"
                class="w-full border rounded-lg p-3 mt-2">{{ old('deskripsi',$produk->deskripsi) }}</textarea>

        </div>

        {{-- Gambar --}}
        <div class="mt-5">

            <label class="font-semibold">
                Gambar Saat Ini
            </label>

            <div class="mt-3">

                @if($produk->gambar)

                    <img
                        src="{{ asset('storage/'.$produk->gambar) }}"
                        class="w-40 h-40 object-cover rounded-lg border shadow">

                @else

                    <span class="text-gray-500">
                        Tidak ada gambar
                    </span>

                @endif

            </div>

        </div>

        {{-- Upload Gambar Baru --}}
        <div class="mt-5">

            <label class="font-semibold">
                Ganti Gambar
            </label>

            <input
                type="file"
                name="gambar"
                class="w-full border rounded-lg p-3 mt-2">

        </div>

        <div class="mt-8 flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Simpan Perubahan

            </button>

            <a href="{{ route('produk.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection