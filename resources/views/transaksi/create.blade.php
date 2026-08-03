@extends('layouts.admin')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">
        Tambah Transaksi
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transaksi.store') }}" method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <label class="block font-semibold mb-2">
                        Tanggal Transaksi
                    </label>

                    <input
                        type="date"
                        name="tanggal_transaksi"
                        value="{{ date('Y-m-d') }}"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                </div>

                <div>

                    <label class="block font-semibold mb-2">
                        Pegawai
                    </label>

                    <select
                        name="id_pegawai"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                        <option value="">-- Pilih Pegawai --</option>

                        @foreach($pegawai as $item)

                            <option value="{{ $item->id_pegawai }}">

                                {{ $item->nama_pegawai }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <h3 class="text-xl font-bold mt-8 mb-4">
                Detail Produk
            </h3>

            <div class="overflow-x-auto">

                <table class="w-full border" id="tabelProduk">

                    <thead class="bg-slate-100">

                        <tr>

                            <th class="border p-3">Produk</th>
                            <th class="border p-3">Harga</th>
                            <th class="border p-3">Jumlah</th>
                            <th class="border p-3">Subtotal</th>
                            <th class="border p-3">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td class="border p-2">

                                <select
                                    name="id_produk[]"
                                    class="produk w-full border rounded-lg p-2">

                                    <option value="">Pilih Produk</option>

                                    @foreach($produk as $item)

                                        <option
                                            value="{{ $item->id_produk }}"
                                            data-harga="{{ $item->harga_jual }}">

                                            {{ $item->nama_produk }}

                                        </option>

                                    @endforeach

                                </select>

                            </td>

                            <td class="border p-2">

                                <input
                                    type="text"
                                    class="harga w-full border rounded-lg p-2 bg-gray-100"
                                    readonly>

                            </td>

                            <td class="border p-2">

                                <input
                                    type="number"
                                    name="jumlah[]"
                                    class="jumlah w-full border rounded-lg p-2"
                                    min="1"
                                    value="1">

                            </td>

                            <td class="border p-2">

                                <input
                                    type="text"
                                    class="subtotal w-full border rounded-lg p-2 bg-gray-100"
                                    readonly>

                            </td>

                            <td class="border text-center">

                                <button
                                    type="button"
                                    class="hapus bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                                    Hapus

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="mt-4">

                <button
                    type="button"
                    id="tambahBaris"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">

                    + Tambah Produk

                </button>

            </div>

            <div class="mt-6 text-right">

                <h2 class="text-2xl font-bold">

                    Total :
                    <span id="totalBayar">

                        Rp 0

                    </span>

                </h2>

            </div>

            <div class="flex gap-3 mt-8">

                <button
                    type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">

                    Simpan

                </button>

                <a
                    href="{{ route('transaksi.index') }}"
                    class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<script>

const tabel = document.querySelector('#tabelProduk tbody');
const tombolTambah = document.getElementById('tambahBaris');

function hitungTotal(){

    let total = 0;

    document.querySelectorAll('#tabelProduk tbody tr').forEach(function(row){

        const produk = row.querySelector('.produk');
        const harga = row.querySelector('.harga');
        const jumlah = row.querySelector('.jumlah');
        const subtotal = row.querySelector('.subtotal');

        let h = produk.options[produk.selectedIndex]?.dataset.harga ?? 0;

        harga.value = Number(h).toLocaleString('id-ID');

        let sub = h * jumlah.value;

        subtotal.value = Number(sub).toLocaleString('id-ID');

        total += sub;

    });

    document.getElementById('totalBayar').innerHTML =
        'Rp ' + total.toLocaleString('id-ID');

}

document.addEventListener('change', function(e){

    if(e.target.classList.contains('produk') ||
       e.target.classList.contains('jumlah')){

        hitungTotal();

    }

});

document.addEventListener('keyup', function(e){

    if(e.target.classList.contains('jumlah')){

        hitungTotal();

    }

});

tombolTambah.onclick = function(){

    let baris = tabel.rows[0].cloneNode(true);

    baris.querySelector('.produk').selectedIndex = 0;
    baris.querySelector('.harga').value = '';
    baris.querySelector('.jumlah').value = 1;
    baris.querySelector('.subtotal').value = '';

    tabel.appendChild(baris);

};

document.addEventListener('click', function(e){

    if(e.target.classList.contains('hapus')){

        if(tabel.rows.length > 1){

            e.target.closest('tr').remove();

            hitungTotal();

        }

    }

});

</script>

@endsection