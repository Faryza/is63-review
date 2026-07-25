{{-- resources/views/prodi/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Program Studi')
@section('page-title', 'Edit Program Studi')

@section('page-actions')
    <a href="{{ route('prodi.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
@endsection

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit Program Studi: {{ $prodi->nama_prodi }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('prodi.update', $prodi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="kode_prodi">Kode Program Studi <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('kode_prodi') is-invalid @enderror"
                               id="kode_prodi"
                               name="kode_prodi"
                               value="{{ old('kode_prodi', $prodi->kode_prodi) }}"
                               maxlength="10"
                               required>
                        @error('kode_prodi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama_prodi">Nama Program Studi <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('nama_prodi') is-invalid @enderror"
                               id="nama_prodi"
                               name="nama_prodi"
                               value="{{ old('nama_prodi', $prodi->nama_prodi) }}"
                               maxlength="100"
                               required>
                        @error('nama_prodi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jenjang">Jenjang <span class="text-danger">*</span></label>
                        <select class="form-control @error('jenjang') is-invalid @enderror"
                                id="jenjang"
                                name="jenjang"
                                required>
                            <option value="">-- Pilih Jenjang --</option>
                            @foreach(['D3', 'S1', 'S2', 'S3'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang', $prodi->jenjang) === $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                        @error('jenjang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-control @error('status') is-invalid @enderror"
                                id="status"
                                name="status"
                                required>
                            <option value="">-- Pilih Status --</option>
                            <option value="aktif" {{ old('status', $prodi->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $prodi->status) === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <a href="{{ route('prodi.index') }}" class="btn btn-secondary mr-2">Batal</a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
