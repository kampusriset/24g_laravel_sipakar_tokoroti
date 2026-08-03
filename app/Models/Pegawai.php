<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai';

    protected $fillable = [
        'id_user',
        'nama_pegawai',
        'jabatan',
        'no_telepon',
        'alamat',
    ];

    /**
     * Relasi ke akun login (users)
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id'
        );
    }

    /**
     * Relasi ke transaksi
     */
    public function transaksi()
    {
        return $this->hasMany(
            Transaksi::class,
            'id_pegawai',
            'id_pegawai'
        );
    }
}