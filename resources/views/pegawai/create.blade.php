@extends('layouts.admin')

@section('title','Tambah Pegawai')

@section('content')

<div class="bg-white rounded-2xl shadow-lg p-8 max-w-3xl">

    <h1 class="text-3xl font-bold mb-8">

        Tambah Pegawai

    </h1>

    <form action="{{ route('pegawai.store') }}" method="POST">

        @csrf

        <div class="mb-5">

            <label>Nama Pegawai</label>

            <input
                type="text"
                name="nama_pegawai"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('nama_pegawai') }}">

        </div>

        <div class="mb-5">

            <label>Jabatan</label>

            <input
                type="text"
                name="jabatan"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('jabatan') }}">

        </div>

        <div class="mb-5">

            <label>No Telepon</label>

            <input
                type="text"
                name="no_telepon"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('no_telepon') }}">

        </div>

        <div class="mb-6">

            <label>Alamat</label>

            <textarea
                name="alamat"
                rows="4"
                class="w-full border rounded-lg p-3 mt-2">{{ old('alamat') }}</textarea>

        </div>

        <div class="flex gap-3">

            <button
                class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">

                Simpan

            </button>

            <a href="{{ route('pegawai.index') }}"
                class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection