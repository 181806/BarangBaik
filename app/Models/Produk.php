<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_user',
        'id_bencana',
        'gambar_produk',
        'nama_produk',
        'deskripsi_produk',
        'Jumlah_produk', // Note: capital J to match database column
        'status',
        'updated_by'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'id_bencana', 'id_bencana');
    }
}