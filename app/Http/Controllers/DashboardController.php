<?php
 
namespace App\Http\Controllers;
 
use App\Models\Prodi;
use App\Models\Mahasiswa;
use App\Models\Nilai;
 
class DashboardController extends Controller
{
    public function index()
    {
        $totalProdi      = Prodi::count();
        $totalMahasiswa  = Mahasiswa::count();
        $totalNilai      = Nilai::count();
        $mahasiswaAktif  = Mahasiswa::where('status', 'aktif')->count();

        return view('dashboard', compact(
            'totalProdi',
            'totalMahasiswa',
            'totalNilai',
            'mahasiswaAktif'
        ));
    }
}
