@extends('layouts.admin')

@section('title', 'Data Pegawai')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-slate-800">
        Data Pegawai
    </h1>

    <a href="{{ route('pegawai.create') }}"
        class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow transition">

        + Tambah Pegawai

    </a>

</div>

<div class="bg-white rounded-2xl shadow-lg p-8">

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>

    @endif

    <form method="GET" class="flex justify-end gap-3 mb-6">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari pegawai..."
            class="border rounded-lg px-4 py-2 w-72">

        <button
            class="bg-slate-700 text-white px-6 rounded-lg hover:bg-slate-800">

            Cari

        </button>

    </form>

    <table class="w-full border border-slate-300">

        <thead class="bg-slate-100">

            <tr>

                <th class="border p-3">No</th>
                <th class="border p-3">Nama Pegawai</th>
                <th class="border p-3">Jabatan</th>
                <th class="border p-3">No Telepon</th>
                <th class="border p-3">Alamat</th>
                <th class="border p-3 text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($pegawai as $item)

            <tr>

                <td class="border p-3 text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="border p-3">
                    {{ $item->nama_pegawai }}
                </td>

                <td class="border p-3">
                    {{ $item->jabatan }}
                </td>

                <td class="border p-3">
                    {{ $item->no_telepon }}
                </td>

                <td class="border p-3">
                    {{ $item->alamat }}
                </td>

                <td class="border p-3">

                    <div class="flex justify-center gap-2">

                        <a href="{{ route('pegawai.edit',$item->id_pegawai) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Edit

                        </a>

                        <form action="{{ route('pegawai.destroy',$item->id_pegawai) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin ingin menghapus?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                Hapus

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6"
                    class="text-center py-8 text-slate-500">

                    Data Pegawai Belum Ada

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    <div class="mt-6">

        {{ $pegawai->links() }}

    </div>

</div>

@endsection