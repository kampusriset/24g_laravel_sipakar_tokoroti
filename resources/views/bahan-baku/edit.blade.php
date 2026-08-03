@extends('layouts.admin')

@section('title', 'Edit Bahan Baku')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-slate-800">
            Edit Bahan Baku
        </h1>

       

    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        @if ($errors->any())

            <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">

                <ul class="list-disc ml-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('bahan-baku.update', $bahan->id_bahan) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Nama Bahan
                </label>

                <input
                    type="text"
                    name="nama_bahan"
                    value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700"
                    required>

            </div>

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Satuan
                </label>

                <input
                    type="text"
                    name="satuan"
                    value="{{ old('satuan', $bahan->satuan) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700"
                    required>

            </div>

            <div class="mb-6">

                <label class="block font-semibold mb-2">
                    Stok
                </label>

                <input
                    type="number"
                    name="stok"
                    value="{{ old('stok', $bahan->stok) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700"
                    required>

            </div>

            <button
                type="submit"
                class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow transition">

                 Update

            </button>

            <a href="{{ route('bahan-baku.index') }}"
        class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow">

        Kembali

    </a>
        </form>

    </div>

</div>

@endsection