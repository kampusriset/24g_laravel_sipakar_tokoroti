@extends('layouts.admin')

@section('title', 'Data Pembayaran')

@section('content')

<div class="bg-white rounded-xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-3xl font-bold text-slate-800">
            Data Pembayaran
        </h2>

        <a href="{{ route('pembayaran.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow">

            + Tambah Pembayaran

        </a>

    </div>

    @if(session('success'))

        <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">

            {{ session('error') }}

        </div>

    @endif

    <div class="overflow-x-auto">

        <table class="min-w-full border border-gray-300">

            <thead class="bg-slate-100">

                <tr>

                    <th class="border px-4 py-3">No</th>
                    <th class="border px-4 py-3">Tanggal</th>
                    <th class="border px-4 py-3">Pegawai</th>
                    <th class="border px-4 py-3">Metode</th>
                    <th class="border px-4 py-3">Total</th>
                    <th class="border px-4 py-3">Dibayar</th>
                    <th class="border px-4 py-3">Kembalian</th>
                    <th class="border px-4 py-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pembayaran as $item)

                <tr>

                    <td class="border px-4 py-3 text-center">
                        {{ $pembayaran->firstItem() + $loop->index }}
                    </td>

                    <td class="border px-4 py-3 text-center">
                        {{ date('d-m-Y', strtotime($item->tanggal_pembayaran)) }}
                    </td>

                    <td class="border px-4 py-3 text-center">
                        {{ $item->transaksi->pegawai->nama_pegawai }}
                    </td>

                    <td class="border px-4 py-3 text-center">
                        {{ $item->metode_pembayaran }}
                    </td>

                    <td class="border px-4 py-3 text-center text-green-700 font-semibold">
                        Rp {{ number_format($item->transaksi->total_bayar,0,',','.') }}
                    </td>

                    <td class="border px-4 py-3 text-center">
                        Rp {{ number_format($item->jumlah_dibayar,0,',','.') }}
                    </td>

                    <td class="border px-4 py-3 text-center">
                        Rp {{ number_format($item->jumlah_kembalian,0,',','.') }}
                    </td>

                    <td class="border px-4 py-3 text-center">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('pembayaran.show',$item->id_pembayaran) }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

                                Detail

                            </a>

                            <form action="{{ route('pembayaran.destroy',$item->id_pembayaran) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus pembayaran ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center py-8 text-gray-500">

                        Belum ada data pembayaran.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $pembayaran->links() }}

    </div>

</div>

@endsection