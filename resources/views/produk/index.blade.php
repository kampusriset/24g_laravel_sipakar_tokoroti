@extends('layouts.admin')

@section('title', 'Data produk')

@section('content')

<div class="bg-white rounded-xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-2xl font-bold text-slate-700">
            Data Produk
        </h2>

        <a href="{{ route('produk.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow transition">

            + Tambah Produk

        </a>

    </div>

    {{-- Pesan Berhasil --}}
    @if(session('success'))

        <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">

            {{ session('success') }}

        </div>

    @endif

    {{-- Form Pencarian --}}
    <div class="flex justify-end mb-5">

        <form action="{{ route('produk.index') }}" method="GET" class="flex gap-2">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari produk..."
                class="border rounded-lg px-4 py-2 w-72">

            <button
                type="submit"
                class="bg-slate-700 hover:bg-slate-800 text-white px-5 rounded-lg">

                Cari

            </button>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full border border-gray-300">

            <thead class="bg-slate-100">

                <tr>

                    <th class="border px-4 py-3 text-center">No</th>

                    <th class="border px-4 py-3 text-center">Gambar</th>

                    <th class="border px-4 py-3 text-center">Nama Produk</th>

                    <th class="border px-4 py-3 text-center">Kategori</th>

                    <th class="border px-4 py-3 text-center">Harga</th>

                    <th class="border px-4 py-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($produk as $item)

                    <tr class="hover:bg-slate-50">

                        <td class="border px-4 py-3 text-center align-middle">

                            {{ $produk->firstItem() + $loop->index }}

                        </td>

                        <td class="border px-4 py-3 text-center align-middle">

                            @if($item->gambar)

                                <img
                                    src="{{ asset('storage/'.$item->gambar) }}"
                                    alt="{{ $item->nama_produk }}"
                                    class="w-20 h-20 object-cover rounded-lg border shadow mx-auto">

                            @else

                                <span class="text-gray-400">

                                    Tidak Ada

                                </span>

                            @endif

                        </td>

                        <td class="border px-4 py-3 text-center align-middle">

                            {{ $item->nama_produk }}

                        </td>

                        <td class="border px-4 py-3 text-center align-middle">

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                                {{ $item->kategori->nama_kategori }}

                            </span>

                        </td>

                        <td class="border px-4 py-3 text-center align-middle">

                            <span class="font-semibold text-green-700">

                                Rp {{ number_format($item->harga_jual,0,',','.') }}

                            </span>

                        </td>

                        <td class="border px-4 py-3 text-center align-middle">

                            <div class="flex justify-center items-center gap-2">

                                <a href="{{ route('produk.edit', $item->id_produk) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow">

                                    Edit

                                </a>

                                <form action="{{ route('produk.destroy', $item->id_produk) }}"
                                    method="POST"
                                    class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-8 text-gray-500">

                            Belum ada data produk.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $produk->links() }}

    </div>

</div>

@endsection