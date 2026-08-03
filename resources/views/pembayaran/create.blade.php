@extends('layouts.admin')

@section('title','Tambah Pembayaran')

@section('content')

<div class="max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">
        Tambah Pembayaran
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        @if(session('error'))

            <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">
                {{ session('error') }}
            </div>

        @endif

        <form action="{{ route('pembayaran.store') }}" method="POST">

            @csrf

            <div class="grid grid-cols-2 gap-6">

                <div>

                    <label class="font-semibold block mb-2">
                        Transaksi
                    </label>

                    <select
                        name="id_transaksi"
                        id="transaksi"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                        <option value="">
                            -- Pilih Transaksi --
                        </option>

                        @foreach($transaksi as $item)

                            <option
                                value="{{ $item->id_transaksi }}"
                                data-total="{{ $item->total_bayar }}">

                                TRX-{{ $item->id_transaksi }}
                                | {{ $item->pegawai->nama_pegawai }}
                                | Rp {{ number_format($item->total_bayar,0,',','.') }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="font-semibold block mb-2">
                        Metode Pembayaran
                    </label>

                    <select
                        name="metode_pembayaran"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer</option>
                        <option value="QRIS">QRIS</option>

                    </select>

                </div>

                <div>

                    <label class="font-semibold block mb-2">
                        Total Bayar
                    </label>

                    <input
                        type="text"
                        id="total"
                        class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                        readonly>

                </div>

                <div>

                    <label class="font-semibold block mb-2">
                        Jumlah Dibayar
                    </label>

                    <input
                        type="number"
                        name="jumlah_dibayar"
                        id="dibayar"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                </div>

            </div>

            <div class="mt-6">

                <label class="font-semibold block mb-2">
                    Kembalian
                </label>

                <input
                    type="text"
                    id="kembalian"
                    class="w-full border rounded-xl px-4 py-3 bg-gray-100"
                    readonly>

            </div>

            <div class="flex gap-3 mt-8">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    Simpan

                </button>

                <a
                    href="{{ route('pembayaran.index') }}"
                    class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<script>

const transaksi = document.getElementById('transaksi');
const total = document.getElementById('total');
const dibayar = document.getElementById('dibayar');
const kembalian = document.getElementById('kembalian');

function hitung(){

    let t = Number(
        transaksi.options[transaksi.selectedIndex]?.dataset.total ?? 0
    );

    total.value = t.toLocaleString('id-ID');

    let bayar = Number(dibayar.value);

    let kembali = bayar - t;

    kembalian.value =
        kembali > 0
        ? kembali.toLocaleString('id-ID')
        : 0;

}

transaksi.addEventListener('change', hitung);
dibayar.addEventListener('keyup', hitung);
dibayar.addEventListener('change', hitung);

</script>

@endsection