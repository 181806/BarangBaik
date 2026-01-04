<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class donasi extends Model
{

    protected $table = 'donasi';
    protected $primaryKey = 'id_donasi';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_bencana',
        'nama_donatur',
        'kontak',
        'nama_barang',
        'kategori_barang',
        'kondisi_barang',
        'deskripsi',
        'foto_barang',
        'status'
    ];

    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'id_bencana');
    }
}

