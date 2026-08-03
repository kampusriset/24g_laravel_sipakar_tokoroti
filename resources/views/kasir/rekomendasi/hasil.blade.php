@extends('kasir.layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>🤖 Hasil AI Rekomendasi</h2>

        <a href="{{ route('kasir.rekomendasi') }}"
           class="btn btn-secondary">
            ← Kembali
        </a>

    </div>

    @if($hasil->count())

        @foreach($hasil as $index => $item)

            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            @if($index==0)
                                <h4>🥇 {{ $item->produk->nama_produk }}</h4>
                            @elseif($index==1)
                                <h4>🥈 {{ $item->produk->nama_produk }}</h4>
                            @else
                                <h4>🥉 {{ $item->produk->nama_produk }}</h4>
                            @endif

                            <p class="text-muted mb-1">
                                {{ $item->produk->kategori->nama_kategori ?? '-' }}
                            </p>

                            <p>
                                {{ $item->produk->deskripsi }}
                            </p>

                            <h5 class="text-success">
                                Rp {{ number_format($item->produk->harga_jual,0,',','.') }}
                            </h5>

                        </div>

                        <div class="text-end">

                            <h2 class="fw-bold text-primary">
                                {{ number_format($item->persentase,2) }}%
                            </h2>

                            <small>Tingkat Kecocokan</small>

                            <br><br>

                            <span class="badge bg-{{ $item->warna }}">
                                {{ $item->confidence }}
                            </span>

                        </div>

                    </div>
                                        <div class="progress mt-4" style="height:28px;">

                        <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $item->persentase }}%;">

                            {{ number_format($item->persentase,2) }}%

                        </div>

                    </div>

                    @if(!empty($item->alasan) && count($item->alasan))

                    <hr>

                    <h4 class="mt-4 mb-3">
                        💡 Alasan Rekomendasi
                    </h4>

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead class="table-light">

                                <tr>

                                    <th>Gejala</th>

                                    <th>CF User</th>

                                    <th>CF Pakar</th>

                                    <th>CF Rule</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($item->alasan as $alasan)

                                <tr>

                                    <td>{{ $alasan['gejala'] }}</td>

                                    <td>{{ $alasan['cf_user'] }}</td>

                                    <td>{{ $alasan['cf_pakar'] }}</td>

                                    <td>{{ $alasan['cf_rule'] }}</td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @endif
                                        @if(!empty($item->detail) && count($item->detail))

                    <hr>

                    <h4 class="mt-4 mb-3">
                        📋 Detail Perhitungan CF Rule
                    </h4>

                    <div class="table-responsive">

                        <table class="table table-striped table-bordered">

                            <thead class="table-primary">

                                <tr>

                                    <th>Kode</th>

                                    <th>Gejala</th>

                                    <th>CF User</th>

                                    <th>CF Pakar</th>

                                    <th>CF Rule</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($item->detail as $detail)

                                <tr>

                                    <td>{{ $detail['kode_gejala'] }}</td>

                                    <td>{{ $detail['gejala'] }}</td>

                                    <td>{{ $detail['cf_user'] }}</td>

                                    <td>{{ $detail['cf_pakar'] }}</td>

                                    <td>{{ $detail['cf_rule'] }}</td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @endif
                                        @if(!empty($item->combine) && count($item->combine))

                    <hr>

                    <h4 class="mt-4 mb-3">

                        🧮 Perhitungan Combine CF

                    </h4>

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead class="table-success">

                                <tr>

                                    <th>Langkah</th>

                                    <th>CF Lama</th>

                                    <th>CF Baru</th>

                                    <th>Rumus</th>

                                    <th>Hasil</th>

                                </tr>

                            </thead>

                            <tbody>
                                                                @foreach($item->combine as $i => $combine)

                                    @if($i==0)

                                    <tr>

                                        <td>1</td>

                                        <td>-</td>

                                        <td>{{ $combine['hasil'] }}</td>

                                        <td>CF Awal</td>

                                        <td>

                                            <strong>{{ $combine['hasil'] }}</strong>

                                        </td>

                                    </tr>

                                    @else

                                    <tr>

                                        <td>{{ $i+1 }}</td>

                                        <td>{{ $combine['cf_lama'] }}</td>

                                        <td>{{ $combine['cf_baru'] }}</td>

                                        <td>

                                            {{ $combine['cf_lama'] }}

                                            +

                                            (

                                            {{ $combine['cf_baru'] }}

                                            ×

                                            (1 -

                                            {{ $combine['cf_lama'] }}

                                            )

                                            )

                                        </td>

                                        <td>

                                            <strong>

                                                {{ $combine['hasil'] }}

                                            </strong>

                                        </td>

                                    </tr>

                                    @endif

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @endif
                                        <div class="mt-4">

                        <form action="{{ route('kasir.cart.add',$item->produk->id_produk) }}"
                              method="POST">

                            @csrf

                            <button class="btn btn-success">

                                🛒 Tambah ke Keranjang

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @endforeach

    @else

        <div class="alert alert-warning">

            Belum ada hasil rekomendasi.

        </div>

    @endif

</div>

@endsection

            