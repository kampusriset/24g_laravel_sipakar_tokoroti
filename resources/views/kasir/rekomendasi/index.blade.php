@extends('kasir.layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🤖 AI Rekomendasi Produk</h2>

        <a href="{{ route('kasir.transaksi') }}" class="btn btn-secondary">
            ← Kembali ke Kasir
        </a>
    </div>

    <form method="POST" action="{{ route('kasir.rekomendasi.proses') }}">
        @csrf

        @php
            $opsi = [
                ['nilai' => '1.0', 'label' => 'Sangat Yakin'],
                ['nilai' => '0.8', 'label' => 'Yakin'],
                ['nilai' => '0.6', 'label' => 'Cukup Yakin'],
                ['nilai' => '0.4', 'label' => 'Sedikit Yakin'],
                ['nilai' => '0.2', 'label' => 'Kurang Yakin'],
                ['nilai' => '0.0', 'label' => 'Tidak'],
            ];
        @endphp

        @foreach ($gejalas as $gejala)

            <div class="card mb-3 shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold">
                        {{ $gejala->kode_gejala }}
                    </h5>

                    <p class="mb-3">
                        {{ $gejala->pertanyaan }}
                    </p>

                    @foreach($opsi as $item)

                        <div class="form-check mb-2">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="gejala[{{ $gejala->id_gejala }}]"
                                value="{{ $item['nilai'] }}"
                                required>

                            <label class="form-check-label">
                                {{ $item['label'] }}
                            </label>

                        </div>

                    @endforeach

                </div>

            </div>

        @endforeach

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-success btn-lg">
                🤖 Hitung Rekomendasi
            </button>
        </div>

    </form>

</div>
@endsection