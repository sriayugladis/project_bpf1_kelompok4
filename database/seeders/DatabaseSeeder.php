<?php

namespace Database\Seeders;

use App\Models\Modul;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );

        // [judul, tanggal, jumlah peserta contoh]
        $jadwal = [
            ['Dasar jaringan komputer',       now()->next('Saturday'),               18],
            ['Konfigurasi router dan switch', now()->next('Saturday')->addWeek(),     9],
            ['Pengenalan subnetting',         now()->next('Saturday')->addWeeks(2),   3],
        ];

        foreach ($jadwal as [$judul, $tanggal, $jumlah]) {
            $p = Pelatihan::firstOrCreate(
                ['judul' => $judul],
                ['tanggal' => $tanggal, 'tempat' => 'Lab jaringan', 'kuota' => 30]
            );
            for ($i = 1; $i <= $jumlah; $i++) {
                Pendaftaran::firstOrCreate(
                    ['pelatihan_id' => $p->id, 'nim' => sprintf('24%03d%05d', $p->id, $i)],
                    ['nama' => "Peserta $i", 'kelas' => '2TIB']
                );
            }
        }

        $isi1 = <<<'TXT'
APA ITU JARINGAN KOMPUTER?
Jaringan komputer adalah kumpulan perangkat yang saling terhubung untuk berbagi data dan sumber daya, seperti file, printer, dan koneksi internet.

PERANGKAT UTAMA
- Router: menghubungkan jaringan yang berbeda dan menentukan jalur pengiriman data.
- Switch: menghubungkan perangkat dalam satu jaringan lokal (LAN).  
- Access Point: menyediakan koneksi nirkabel (WiFi).
- Kabel UTP: media transmisi yang umum dipakai di LAN.

MODEL OSI (7 LAYER)
1. Physical
2. Data Link
3. Network
4. Transport
5. Session
6. Presentation
7. Application

ALAMAT IP
IPv4 terdiri dari 32 bit, ditulis dalam 4 bagian. Contoh: 192.168.1.10 dengan subnet mask 255.255.255.0. Alamat IP dipakai untuk mengenali perangkat di dalam jaringan.

TOPOLOGI JARINGAN
Bentuk susunan perangkat dalam jaringan: star, bus, ring, dan mesh. Topologi star paling umum dipakai karena mudah dikelola.
TXT;

        $isi2 = <<<'TXT'
APA ITU VLAN?
VLAN (Virtual LAN) memisahkan jaringan secara logis di dalam satu switch. Setiap VLAN menjadi broadcast domain sendiri, sehingga lalu lintas lebih rapi dan lebih aman.

LANGKAH KONFIGURASI DI SWITCH CISCO
1. Buat VLAN:
vlan 10
name Mahasiswa

2. Pasang port ke VLAN:
interface fastEthernet 0/1
switchport mode access
switchport access vlan 10

3. Port penghubung antar switch dibuat trunk:
interface fastEthernet 0/24
switchport mode trunk

4. Cek hasilnya:
show vlan brief

KOMUNIKASI ANTAR VLAN
Perangkat di VLAN berbeda tidak bisa saling berkomunikasi tanpa router. Salah satu caranya adalah router-on-a-stick, yaitu satu port router dibagi menjadi beberapa subinterface dengan encapsulation dot1Q, satu untuk setiap VLAN.
TXT;

        $isi3 = <<<'TXT'
APA ITU DYNAMIC ROUTING?
Dynamic routing membuat router saling bertukar informasi rute secara otomatis, jadi tidak perlu menulis rute satu per satu seperti static routing.

OSPF
- Protokol routing jenis link-state yang terbuka (open standard).
- Metriknya adalah cost.
- Jaringan dibagi menjadi area, dan area 0 adalah backbone.

Contoh konfigurasi:
router ospf 1
network 192.168.1.0 0.0.0.255 area 0

EIGRP
- Protokol routing milik Cisco.
- Metriknya memakai bandwidth dan delay.
- Konvergensinya cepat.

Contoh konfigurasi:
router eigrp 100
network 192.168.1.0

PERINTAH PENGECEKAN
show ip route
show ip ospf neighbor
show ip eigrp neighbors
TXT;

        foreach (
            [
                ['Pengenalan jaringan komputer', 1, 'dasar',    $isi1],
                ['Konfigurasi VLAN',             2, 'menengah', $isi2],
                ['Routing OSPF dan EIGRP',       3, 'lanjut',   $isi3],
            ] as [$judul, $pertemuan, $level, $isi]
        ) {
            Modul::firstOrCreate(
                ['judul' => $judul],
                ['pertemuan' => $pertemuan, 'level' => $level, 'isi' => $isi]
            );
        }
    }
};
