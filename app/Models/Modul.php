<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $fillable = [
        'pelatihan_id', 'pertemuan', 'judul', 'deskripsi', 'level',
        'isi', 'link', 'file_path', 'file_name',
    ];

    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function hasLink(): bool
    {
        return filled($this->link) && $this->link !== '#';
    }

    public function fileUrl(): ?string
    {
        return $this->file_path ? asset($this->file_path) : null;
    }

    public function fileType(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        return match (strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION))) {
            'pdf' => 'pdf',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'image',
            default => 'lain',
        };
    }
}