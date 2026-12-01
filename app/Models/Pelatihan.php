<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
        'tempat',
        'kuota',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function moduls()
    {
        return $this->hasMany(Modul::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
};