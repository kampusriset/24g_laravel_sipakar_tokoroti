@extends('layouts.admin')

@section('title','Edit Pegawai')

@section('content')

<div class="bg-white rounded-2xl shadow-lg p-8 max-w-3xl">

    <h1 class="text-3xl font-bold mb-8">

        Edit Pegawai

    </h1>

    <form action="{{ route('pegawai.update',$pegawai->id_pegawai) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-5">

            <label>Nama Pegawai</label>

            <input
                type="text"
                name="nama_pegawai"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('nama_pegawai',$pegawai->nama_pegawai) }}">

        </div>

        <div class="mb-5">

            <label>Jabatan</label>

            <input
                type="text"
                name="jabatan"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('jabatan',$pegawai->jabatan) }}">

        </div>

        <div class="mb-5">

            <label>No Telepon</label>

            <input
                type="text"
                name="no_telepon"
                class="w-full border rounded-lg p-3 mt-2"
                value="{{ old('no_telepon',$pegawai->no_telepon) }}">

        </div>

        <div class="mb-6">

            <label>Alamat</label>

            <textarea
                name="alamat"
                rows="4"
                class="w-full border rounded-lg p-3 mt-2">{{ old('alamat',$pegawai->alamat) }}</textarea>

        </div>

        <div class="flex gap-3">

            <button
                class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">

                Update

            </button>

            <a href="{{ route('pegawai.index') }}"
                class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection