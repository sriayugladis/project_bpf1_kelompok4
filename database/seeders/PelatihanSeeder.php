<?php

namespace Database\Seeders;

use App\Models\Pelatihan;
use Illuminate\Database\Seeder;

class PelatihanSeeder extends Seeder
{
    public function run(): void
    {
        Pelatihan::create([
            'judul'           => 'Dasar Jaringan Komputer',
            'deskripsi'       => 'Pengenalan konsep jaringan dan perangkat Cisco.',
            'tanggal_mulai'   => '2026-12-15',
            'tanggal_selesai' => '2026-12-19',
            'tempat'          => 'Lab Jaringan',
            'kuota'           => 30,
            'status'          => 'buka',
        ]);

        Pelatihan::create([
            'judul'           => 'Packet Tracer: VLAN dan Routing',
            'deskripsi'       => 'Praktik konfigurasi VLAN dan routing di Packet Tracer.',
            'tanggal_mulai'   => '2026-12-22',
            'tanggal_selesai' => '2026-12-26',
            'tempat'          => 'Lab Jaringan',
            'kuota'           => 25,
            'status'          => 'buka',
        ]);
    }
}