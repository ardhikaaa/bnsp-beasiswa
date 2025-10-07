<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Daftar extends Model
{
    protected $table = 'daftars';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'semester',
        'ipk',
        'beasiswa_id',
        'file'
    ];

    public function beasiswa()
    {
        return $this->belongsTo(Beasiswa::class);
    }


}
