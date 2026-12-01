<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $fillable = [
        'pelatihan_id',
        'pertemuan',
        'judul',
        'deskripsi',
        'isi',
        'level',
        'link',
    ];

    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class);
    }
}
