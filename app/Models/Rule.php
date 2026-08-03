<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $table = 'rule';

    protected $primaryKey = 'id_rule';

    protected $fillable = [
        'id_produk',
        'id_gejala',
        'cf_pakar',
    ];

    public function produk()
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }

    public function gejala()
    {
        return $this->belongsTo(
            Gejala::class,
            'id_gejala',
            'id_gejala'
        );
    }
}