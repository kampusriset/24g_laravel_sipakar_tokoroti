@extends('layouts.admin')

@section('title', 'Kategori Produk')

@section('content')

    <name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori Produk
        </h2>
    

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                @if ($errors->any())

                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('kategori.update',$kategori) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label class="block font-medium mb-2">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            name="nama_kategori"
                            value="{{ old('nama_kategori',$kategori->nama_kategori) }}"
                            class="w-full border rounded px-3 py-2"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="block font-medium mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            name="deskripsi_kategori"
                            rows="4"
                            class="w-full border rounded px-3 py-2">{{ old('deskripsi_kategori',$kategori->deskripsi_kategori) }}</textarea>

                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-yellow-500 text-white px-4 py-2 rounded">

                            Update

                        </button>

                        <a href="{{ route('kategori.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection