<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    protected $table = 'beasiswas';

    protected $fillable = [
        'nama_beasiswa',
        'desc'
    ];

    public function daftar()
    {
        return $this->hasMany(Daftar::class);
    }
}
