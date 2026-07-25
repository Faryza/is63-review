<?php
// database/seeders/NilaiSeeder.php
 
namespace Database\Seeders;
 
use App\Models\Mahasiswa;
use App\Models\Nilai;
use Illuminate\Database\Seeder;
 
class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        if (Mahasiswa::count() === 0) {
            $this->command->warn('MahasiswaSeeder harus dijalankan lebih dulu!');
            return;
        }
 
        // Setiap mahasiswa mendapat 5 nilai
        $matakuliahs = [
            ['kode_mk' => 'MK001', 'nama_mk' => 'Pemrograman Web', 'sks' => 3],
            ['kode_mk' => 'MK002', 'nama_mk' => 'Basis Data', 'sks' => 3],
            ['kode_mk' => 'MK003', 'nama_mk' => 'Algoritma dan Pemrograman', 'sks' => 4],
            ['kode_mk' => 'MK004', 'nama_mk' => 'Sistem Operasi', 'sks' => 3],
            ['kode_mk' => 'MK005', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3],
        ];

        $nilaiFn = function ($angka) {
            if ($angka >= 85) return 'A';
            if ($angka >= 75) return 'B';
            if ($angka >= 65) return 'C';
            if ($angka >= 55) return 'D';
            return 'E';
        };

        Mahasiswa::all()->each(function ($mahasiswa) use ($matakuliahs, $nilaiFn) {
            foreach ($matakuliahs as $mk) {
                $angka = rand(50, 100);
                Nilai::firstOrCreate(
                    [
                        'mahasiswa_id'   => $mahasiswa->id,
                        'kode_mk'        => $mk['kode_mk'],
                        'tahun_akademik' => 2024,
                        'semester'       => 1,
                    ],
                    [
                        'nama_mk'        => $mk['nama_mk'],
                        'sks'            => $mk['sks'],
                        'nilai_angka'    => $angka,
                        'nilai_huruf'    => $nilaiFn($angka),
                    ]
                );
            }
        });
    }
}
