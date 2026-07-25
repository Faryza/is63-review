<?php
// database/seeders/MahasiswaSeeder.php
 
namespace Database\Seeders;
 
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Database\Seeder;
 
class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan data prodi sudah ada
        if (Prodi::count() === 0) {
            $this->command->warn('ProdiSeeder harus dijalankan lebih dulu!');
            return;
        }
 
        // Buat 30 mahasiswa dummy menggunakan Factory
        Mahasiswa::factory(30)->create();
 
        // Tambah 1 data mahasiswa manual untuk keperluan testing
        $prodi = Prodi::where('kode_prodi', 'TI')->first();
        if ($prodi) {
            Mahasiswa::firstOrCreate(
                ['nim' => '2021001'],
                [
                    'prodi_id' => $prodi->id,
                    'nim'      => '2021001',
                    'nama'     => 'Budi Santoso',
                    'email'    => 'budi@example.com',
                    'angkatan' => 2021,
                    'status'   => 'aktif',
                    'no_hp'    => '081234567890',
                    'alamat'   => 'Jl. Mawar No. 1, Jakarta',
                ]
            );
        }
    }
}
