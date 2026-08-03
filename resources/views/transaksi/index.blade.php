@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-slate-800">
        Data Transaksi
    </h1>

    <div class="flex gap-3">

        <a href="{{ route('transaksi.export') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow transition">

            Export Excel

        </a>

        <a href="{{ route('transaksi.export.pdf') }}"
            class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl shadow transition">

            Export PDF

        </a>

        <a href="{{ route('transaksi.create') }}"
            class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow transition">

            + Tambah Transaksi

        </a>

    </div>

</div>

<div class="bg-white rounded-2xl shadow-lg p-8">

    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded-lg mb-5">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded-lg mb-5">

            {{ session('error') }}

        </div>

    @endif

    <form
        action="{{ route('transaksi.index') }}"
        method="GET"
        class="flex justify-end gap-3 mb-6">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari pegawai..."
            class="border rounded-lg px-4 py-2 w-72">

        <button
            type="submit"
            class="bg-slate-700 hover:bg-slate-800 text-white px-6 py-2 rounded-lg">

            Cari

        </button>

    </form>

    <div class="overflow-x-auto">

        <table class="min-w-full border border-slate-300">

            <thead class="bg-slate-100">

                <tr>

                    <th class="border p-3">No</th>
                    <th class="border p-3">Tanggal</th>
                    <th class="border p-3">Pegawai</th>
                    <th class="border p-3">Total Bayar</th>
                    <th class="border p-3">Status</th>
                    <th class="border p-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($transaksi as $item)

                    <tr class="hover:bg-slate-50">

                        <td class="border p-3 text-center">

                            {{ $transaksi->firstItem() + $loop->index }}

                        </td>

                        <td class="border p-3 text-center">

                            {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}

                        </td>

                        <td class="border p-3 text-center">

                            {{ $item->pegawai->nama_pegawai }}

                        </td>

                        <td class="border p-3 text-center font-semibold text-green-700">

                            Rp {{ number_format($item->total_bayar,0,',','.') }}

                        </td>

                        <td class="border p-3 text-center">

                            @if($item->status_transaksi == 'Pending')

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                                    Pending

                                </span>

                            @elseif($item->status_transaksi == 'Selesai')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                    Selesai

                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                                    Dibatalkan

                                </span>

                            @endif

                        </td>

                        <td class="border p-3">

                            <div class="flex justify-center gap-2">

                                <a
                                    href="{{ route('transaksi.show', $item->id_transaksi) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">

                                    Detail

                                </a>

                                <form
                                    action="{{ route('transaksi.destroy', $item->id_transaksi) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus transaksi?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-8 text-slate-500">

                            Belum ada data transaksi.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $transaksi->links() }}

    </div>

</div>

@endsection