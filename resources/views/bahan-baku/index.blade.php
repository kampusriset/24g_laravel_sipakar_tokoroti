@extends('layouts.admin')

@section('title', 'Data Bahan Baku')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-slate-800">
        Data Bahan Baku
    </h1>

    <a href="{{ route('bahan-baku.create') }}"
        class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow transition">

        + Tambah Bahan Baku

    </a>

</div>

<div class="bg-white rounded-2xl shadow-lg p-8">

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>

    @endif

    <form method="GET" action="{{ route('bahan-baku.index') }}" class="flex justify-end gap-3 mb-6">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari bahan baku..."
            class="border rounded-lg px-4 py-2 w-72">

        <button
            type="submit"
            class="bg-slate-700 text-white px-6 rounded-lg hover:bg-slate-800">

            Cari

        </button>

    </form>

    <table class="w-full border border-slate-300">

        <thead class="bg-slate-100">

            <tr>

                <th class="border p-3">No</th>
                <th class="border p-3">Nama Bahan</th>
                <th class="border p-3">Satuan</th>
                <th class="border p-3">Stok</th>
                <th class="border p-3 text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($bahan as $item)

            <tr class="hover:bg-slate-50">

                <td class="border p-3 text-center">
                    {{ $bahan->firstItem() + $loop->index }}
                </td>

                <td class="border p-3">
                    {{ $item->nama_bahan }}
                </td>

                <td class="border p-3">
                    {{ $item->satuan }}
                </td>

                <td class="border p-3">
                    {{ $item->stok }}
                </td>

                <td class="border p-3">

                    <div class="flex justify-center gap-2">

                        <a href="{{ route('bahan-baku.edit', $item->id_bahan) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                            Edit

                        </a>

                        <form action="{{ route('bahan-baku.destroy', $item->id_bahan) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                Hapus

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5"
                    class="text-center py-8 text-slate-500">

                    Data Bahan Baku Belum Ada

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    <div class="mt-6">

        {{ $bahan->links() }}

    </div>

</div>

@endsection