<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Gejala;
use App\Models\Produk;
use App\Models\Rule;
use App\Models\Pegawai;
use App\Models\HasilRekomendasi;

class RekomendasiController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();

        return view(
            'kasir.rekomendasi.index',
            compact('gejalas')
        );
    }

    public function proses(Request $request)
    {
        $request->validate([
            'gejala' => 'required|array'
        ]);

        $pegawai = auth()->user()->pegawai;

        if (!$pegawai) {
            return back()->with(
                'error',
                'Data pegawai tidak ditemukan.'
            );
        }

        $jawaban = $request->gejala;

        $hasil = [];

        $produks = Produk::with('kategori')->get();

                foreach ($produks as $produk) {

            $rules = Rule::with('gejala')
                ->where('id_produk', $produk->id_produk)
                ->orderBy('id_gejala')
                ->get();

            if ($rules->isEmpty()) {
                continue;
            }

            $nilaiCF = [];

            $alasan = [];

            $detailPerhitungan = [];

                        foreach ($rules as $rule) {

                $cfUser = isset($jawaban[$rule->id_gejala])
                    ? (float) $jawaban[$rule->id_gejala]
                    : 0;

                $cfRule = $this->hitungCF(
                    $cfUser,
                    $rule->cf_pakar
                );

                $nilaiCF[] = $cfRule;

                $detailPerhitungan[] = [

                    'kode_gejala' => $rule->gejala->kode_gejala,

                    'gejala' => $rule->gejala->nama_gejala,

                    'cf_user' => $cfUser,

                    'cf_pakar' => $rule->cf_pakar,

                    'cf_rule' => round($cfRule, 4),

                ];

                if ($cfUser > 0) {

                    $alasan[] = [

                        'gejala' => $rule->gejala->nama_gejala,

                        'cf_user' => $cfUser,

                        'cf_pakar' => $rule->cf_pakar,

                        'cf_rule' => round($cfRule, 4),

                    ];

                }

            }

                        $combine = [];

            $cfAkhir = array_shift($nilaiCF);

            $combine[] = [

                'langkah' => 1,

                'hasil' => round($cfAkhir, 4),

            ];

            foreach ($nilaiCF as $cf) {

                $cfLama = $cfAkhir;

                $cfAkhir = $cfAkhir + ($cf * (1 - $cfAkhir));

                $combine[] = [

                    'cf_lama' => round($cfLama, 4),

                    'cf_baru' => round($cf, 4),

                    'hasil' => round($cfAkhir, 4),

                ];

            }

            $persentase = round($cfAkhir * 100, 2);

            if ($persentase >= 90) {

                $confidence = 'Almost Certain';

                $warna = 'success';

            } elseif ($persentase >= 70) {

                $confidence = 'Very Likely';

                $warna = 'primary';

            } elseif ($persentase >= 50) {

                $confidence = 'Likely';

                $warna = 'warning';

            } else {

                $confidence = 'Possible';

                $warna = 'danger';

            }

            $hasil[] = [

                'id_produk' => $produk->id_produk,

                'produk' => $produk,

                'nilai_cf' => round($cfAkhir, 4),

                'persentase' => $persentase,

                'confidence' => $confidence,

                'warna' => $warna,

                'alasan' => $alasan,

                'detail' => $detailPerhitungan,

                'combine' => $combine,

            ];

        }

                $hasil = $this->rankingProduk($hasil);

        $this->simpanHasil(
            $pegawai->id_pegawai,
            $hasil
        );

        session()->put(
            'hasil_rekomendasi',
            $hasil
        );

        return redirect()->route(
            'kasir.rekomendasi.hasil'
        );
    }

    private function hitungCF($cfUser, $cfPakar)
    {
        return $cfUser * $cfPakar;
    }

    private function combineCF(array $nilaiCF)
    {
        if (count($nilaiCF) == 0) {
            return 0;
        }

        $cfCombine = array_shift($nilaiCF);

        foreach ($nilaiCF as $cf) {

            $cfCombine = $cfCombine +
                ($cf * (1 - $cfCombine));

        }

        return round($cfCombine, 4);
    }

    private function rankingProduk(array $hasil)
    {
        usort($hasil, function ($a, $b) {

            return $b['nilai_cf'] <=> $a['nilai_cf'];

        });

        return array_slice($hasil, 0, 3);
    }

        private function simpanHasil($idPegawai, array $hasil)
    {
        HasilRekomendasi::where(
            'id_pegawai',
            $idPegawai
        )->delete();

        foreach ($hasil as $item) {

            HasilRekomendasi::create([

                'id_produk' => $item['produk']->id_produk,

                'id_pegawai' => $idPegawai,

                'nilai_cf' => $item['nilai_cf'],

                'persentase' => $item['persentase'],

                'tanggal_rekomendasi' => now(),

            ]);

        }
    }

    public function hasil()
    {
        $pegawai = auth()->user()->pegawai;

        if (!$pegawai) {

            return redirect()
                ->route('kasir.rekomendasi')
                ->with(
                    'error',
                    'Data pegawai tidak ditemukan.'
                );

        }

        $hasil = HasilRekomendasi::with('produk')
            ->where(
                'id_pegawai',
                $pegawai->id_pegawai
            )
            ->orderByDesc('nilai_cf')
            ->get();

        $hasilSession = session(
            'hasil_rekomendasi',
            []
        );

        foreach ($hasil as $item) {

            $item->alasan = [];

            $item->detail = [];

            $item->combine = [];

            $item->confidence = '';

            $item->warna = 'secondary';

            foreach ($hasilSession as $session) {

                if (
                    $session['id_produk'] ==
                    $item->produk->id_produk
                ) {
                    $item->alasan = $session['alasan'];

                    $item->detail = $session['detail'];

                    $item->combine = $session['combine'];

                    $item->confidence = $session['confidence'];

                    $item->warna = $session['warna'];

                    break;

                }

            }

        }

        return view(
            'kasir.rekomendasi.hasil',
            compact('hasil')
        );
    }
}