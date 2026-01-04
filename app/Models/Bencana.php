<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bencana extends Model
{
    protected $table = 'bencana';
    protected $primaryKey = 'id_bencana';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'bencana',
        'lokasi',
        'deskripsi',
        'gambar_bencana'
    ];
}
