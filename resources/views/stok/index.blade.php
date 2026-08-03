@extends('layouts.admin')
@section('title', 'Data Stok Produk')
@section('content')

<div class="bg-white rounded-xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-8">

        <h2 class="text-2xl font-bold text-slate-700">
            Data Stok Produk
        </h2>

        <a href="{{ route('stok.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow transition">

            + Tambah Stok

        </a>

    </div>

    @if(session('success'))
        <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-end mb-5">

        <form method="GET" class="flex gap-2">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari produk..."
                class="w-72 h-11 border rounded-lg px-4">

            <button
                type="submit"
                class="h-11 px-6 bg-slate-700 hover:bg-slate-800 text-white rounded-lg transition">

                Cari

            </button>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full border border-gray-300">

            <thead class="bg-slate-100">

                <tr>

                    <th class="border px-4 py-3 text-center">No</th>
                    <th class="border px-4 py-3">Produk</th>
                    <th class="border px-4 py-3 text-center">Jumlah Stok</th>
                    <th class="border px-4 py-3 text-center">Tanggal Update</th>
                    <th class="border px-4 py-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($stok as $item)

                    <tr class="hover:bg-slate-50">

                        <td class="border px-4 py-3 text-center">
                            {{ $stok->firstItem() + $loop->index }}
                        </td>

                        <td class="border px-4 py-3">
                            {{ $item->produk->nama_produk }}
                        </td>

                        <td class="border px-4 py-3 text-center">
                            {{ $item->jumlah_stok }}
                        </td>

                        <td class="border px-4 py-3 text-center">
                            {{ $item->tanggal_update->format('d-m-Y') }}
                        </td>

                        <td class="border px-4 py-3">

                            <div class="flex justify-center items-center gap-2">

                                <a href="{{ route('stok.edit', $item->id_stok) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg transition duration-200">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('stok.destroy', $item->id_stok) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus?')"
                                        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition duration-200">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-10 text-gray-500">

                            Belum ada data stok.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $stok->links() }}

    </div>

</div>

@endsection