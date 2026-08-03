@extends('layouts.admin')

@section('title', 'Data KategoriProduk')

@section('content')

<div class="flex justify-between items-center">
    <h2 class="font-semibold text-2xl text-gray-800">
        Data Kategori Produk
    </h2>

    <a href="{{ route('kategori.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
        + Tambah Kategori
    </a>
</div>

<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-lg rounded-xl p-6">

            <div class="flex justify-end mb-4">

                <form action="{{ route('kategori.index') }}" method="GET" class="flex gap-2">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kategori..."
                        class="border rounded-lg px-3 py-2 w-64">

                    <button
                        type="submit"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg">

                        Cari

                    </button>

                </form>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full border border-gray-300">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border px-4 py-3 text-center">No</th>
                            <th class="border px-4 py-3">Nama Kategori</th>
                            <th class="border px-4 py-3">Deskripsi</th>
                            <th class="border px-4 py-3 text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($kategori as $item)

                        <tr class="hover:bg-gray-50">

                            <td class="border px-4 py-3 text-center">
                                {{ $kategori->firstItem() + $loop->index }}
                            </td>

                            <td class="border px-4 py-3">
                                {{ $item->nama_kategori }}
                            </td>

                            <td class="border px-4 py-3">
                                {{ $item->deskripsi_kategori }}
                            </td>

                            <td class="border px-4 py-3">

                                <div class="flex justify-center items-center gap-2">

                                    <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg transition duration-200">

                                        Edit

                                    </a>

                                    <form action="{{ route('kategori.destroy', $item->id_kategori) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition duration-200">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="4" class="text-center py-6 text-gray-500">

                                Belum ada data kategori.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-5">

                {{ $kategori->links() }}

            </div>

        </div>

    </div>
</div>

@endsection