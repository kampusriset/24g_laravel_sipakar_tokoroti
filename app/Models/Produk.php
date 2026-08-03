<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'harga_jual',
        'deskripsi',
        'gambar',
    ];

    /**
     * Route Model Binding
     */
    public function getRouteKeyName()
    {
        return 'id_produk';
    }

    /**
     * Relasi Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(
            KategoriProduk::class,
            'id_kategori',
            'id_kategori'
        );
    }

    /**
     * Relasi Stok Produk
     * (1 Produk memiliki 1 data stok)
     */
    public function stokProduk()
    {
        return $this->hasOne(
            StokProduk::class,
            'id_produk',
            'id_produk'
        );
    }

    /**
     * Detail Transaksi
     */
    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'id_produk',
            'id_produk'
        );
    }
}