{{-- resources/views/prodi/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Program Studi')
@section('page-title', 'Program Studi')

@section('page-actions')
    <a href="{{ route('prodi.create') }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Prodi
    </a>
@endsection

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Program Studi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode</th>
                        <th>Nama Program Studi</th>
                        <th>Jenjang</th>
                        <th>Status</th>
                        <th>Jumlah Mahasiswa</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prodis as $prodi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $prodi->kode_prodi }}</strong></td>
                        <td>{{ $prodi->nama_prodi }}</td>
                        <td>
                            <span class="badge badge-info">{{ $prodi->jenjang }}</span>
                        </td>
                        <td>
                            @if($prodi->status === 'aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $prodi->mahasiswas_count }}</td>
                        <td>
                            <a href="{{ route('prodi.show', $prodi) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('prodi.edit', $prodi) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('prodi.destroy', $prodi) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus prodi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Belum ada data program studi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $prodis->links() }}
    </div>
</div>
@endsection
