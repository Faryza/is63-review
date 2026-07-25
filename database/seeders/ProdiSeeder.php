<?php
// database/seeders/ProdiSeeder.php
 
namespace Database\Seeders;
 
use App\Models\Prodi;
use Illuminate\Database\Seeder;
 
class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        // Data prodi yang pasti ada (data statis)
        $prodis = [
            ['kode_prodi' => 'TI',  'nama_prodi' => 'Teknik Informatika',       'jenjang' => 'S1', 'status' => 'aktif'],
            ['kode_prodi' => 'SI',  'nama_prodi' => 'Sistem Informasi',          'jenjang' => 'S1', 'status' => 'aktif'],
            ['kode_prodi' => 'MI',  'nama_prodi' => 'Manajemen Informatika',     'jenjang' => 'D3', 'status' => 'aktif'],
            ['kode_prodi' => 'KA',  'nama_prodi' => 'Komputerisasi Akuntansi',  'jenjang' => 'D3', 'status' => 'aktif'],
            ['kode_prodi' => 'MTI', 'nama_prodi' => 'Magister Teknik Informatika', 'jenjang' => 'S2', 'status' => 'aktif'],
        ];

        foreach ($prodis as $prodi) {
            Prodi::firstOrCreate(
                ['kode_prodi' => $prodi['kode_prodi']],
                $prodi
            );
        }
    }
}
