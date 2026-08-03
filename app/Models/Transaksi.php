<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'tanggal_transaksi',
        'id_pegawai',
        'total_bayar',
        'metode_pembayaran',
        'jumlah_dibayar',
        'kembalian',
        'status_transaksi',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'total_bayar' => 'decimal:2',
        'jumlah_dibayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi Pegawai
    |--------------------------------------------------------------------------
    */
    public function pegawai()
    {
        return $this->belongsTo(
            Pegawai::class,
            'id_pegawai',
            'id_pegawai'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Detail Transaksi
    |--------------------------------------------------------------------------
    */
    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'id_transaksi',
            'id_transaksi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Pembayaran
    |--------------------------------------------------------------------------
    */
    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_transaksi',
            'id_transaksi'
        );
    }
}