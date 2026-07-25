{{-- resources/views/prodi/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Program Studi')
@section('page-title', 'Detail Program Studi')

@section('page-actions')
    <a href="{{ route('prodi.index') }}" class="btn btn-sm btn-secondary shadow-sm mr-1">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
    <a href="{{ route('prodi.edit', $prodi) }}" class="btn btn-sm btn-warning shadow-sm">
        <i class="fas fa-edit fa-sm mr-1"></i> Edit
    </a>
@endsection

@section('content')

{{-- Info Prodi --}}
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Program Studi</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Kode</th>
                        <td>: <strong>{{ $prodi->kode_prodi }}</strong></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>: {{ $prodi->nama_prodi }}</td>
                    </tr>
                    <tr>
                        <th>Jenjang</th>
                        <td>: <span class="badge badge-info">{{ $prodi->jenjang }}</span></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>:
                            @if($prodi->status === 'aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Non-Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Total Mahasiswa</th>
                        <td>: <strong>{{ $mahasiswas->total() }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Mahasiswa</h6>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-1"></i> Tambah Mahasiswa
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Angkatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mahasiswas as $mahasiswa)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->nama }}</td>
                                <td>{{ $mahasiswa->angkatan }}</td>
                                <td>
                                    @if($mahasiswa->status === 'aktif')
                                        <span class="badge badge-success">Aktif</span>
                                    @elseif($mahasiswa->status === 'cuti')
                                        <span class="badge badge-warning">Cuti</span>
                                    @elseif($mahasiswa->status === 'lulus')
                                        <span class="badge badge-info">Lulus</span>
                                    @else
                                        <span class="badge badge-danger">DO</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('mahasiswa.show', $mahasiswa) }}"
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada mahasiswa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $mahasiswas->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
