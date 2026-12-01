namespace Database\Seeders;

use App\Models\Modul;
use Illuminate\Database\Seeder;

class ModulSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [1, 'Pengenalan Jaringan Komputer', 'dasar'],
            [2, 'Konfigurasi Dasar Router dan Switch', 'dasar'],
            [3, 'VLAN dan InterVLAN', 'menengah'],
            [4, 'Static Routing', 'menengah'],
            [5, 'Dynamic Routing (OSPF)', 'lanjut'],
        ];

        foreach ($data as [$pertemuan, $judul, $level]) {
            Modul::create([
                'pertemuan' => $pertemuan,
                'judul'     => $judul,
                'level'     => $level,
                'link'      => null, // isi link Google Drive modul nanti
            ]);
        }
    }
}