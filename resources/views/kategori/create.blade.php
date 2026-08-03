@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <h2 class="text-3xl font-bold text-slate-800">
            Tambah Kategori Produk
        </h2>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        @if ($errors->any())

            <div class="bg-red-100 border border-red-400 text-red-700 rounded-xl p-4 mb-6">

                <ul class="list-disc ml-5">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('kategori.store') }}" method="POST">

            @csrf

            <div class="mb-5">

                <label class="block font-semibold text-slate-700 mb-2">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ old('nama_kategori') }}"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700"
                    required>

            </div>

            <div class="mb-6">

                <label class="block font-semibold text-slate-700 mb-2">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi_kategori"
                    rows="4"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700">{{ old('deskripsi_kategori') }}</textarea>

            </div>

            <div class="flex items-center gap-3">

                <button
                    type="submit"
                    class="bg-gradient-to-r from-blue-800 to-blue-900 hover:from-blue-900 hover:to-blue-800 text-white px-6 py-3 rounded-xl shadow-lg transition">

                     Simpan Kategori

                </button>

                <a href="{{ route('kategori.index') }}"
                    class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl shadow-lg transition">

                     Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection