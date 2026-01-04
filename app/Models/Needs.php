<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Needs extends Model
{
    protected $table = 'needs';
    protected $primaryKey = 'id_needs';

    protected $fillable = [
        'id_bencana',
        'needs_name'
    ];

    // Relationship
    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'id_bencana', 'id_bencana');
    }
}
