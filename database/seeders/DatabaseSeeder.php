<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan ini WAJIB diikuti karena adanya foreign key:
        // 1. Prodi dulu (tidak bergantung pada tabel lain)
        // 2. Mahasiswa (bergantung pada Prodi)
        // 3. Nilai (bergantung pada Mahasiswa)
        // 4. User (tidak bergantung pada tabel lain)
        $this->call([
            ProdiSeeder::class,
            MahasiswaSeeder::class,
            NilaiSeeder::class,
            UserSeeder::class,
        ]);
    }
}
