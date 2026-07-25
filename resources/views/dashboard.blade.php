{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')
 
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
 
@section('content')
 
{{-- Baris Kartu Statistik --}}
<div class="row">
 
    {{-- Kartu: Total Prodi --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Program Studi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalProdi }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-university fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu: Total Mahasiswa --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Mahasiswa
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalMahasiswa }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu: Mahasiswa Aktif --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Mahasiswa Aktif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $mahasiswaAktif }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu: Total Nilai --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Nilai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalNilai }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-star fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Quick Actions --}}
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('prodi.create') }}" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-1"></i> Tambah Program Studi
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-block">
                            <i class="fas fa-plus mr-1"></i> Tambah Mahasiswa
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('nilai.create') }}" class="btn btn-success btn-block">
                            <i class="fas fa-plus mr-1"></i> Input Nilai
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
