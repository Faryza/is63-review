<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    /**
     * index() — Tampilkan daftar program studi
     * GET /prodi
     */
    public function index()
    {
        $prodis = Prodi::withCount('mahasiswas')
            ->orderBy('nama_prodi')
            ->paginate(10);

        return view('prodi.index', compact('prodis'));
    }

    /**
     * create() — Tampilkan form tambah prodi
     * GET /prodi/create
     */
    public function create()
    {
        return view('prodi.create');
    }

    /**
     * store() — Simpan prodi baru ke database
     * POST /prodi
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodis,kode_prodi',
            'nama_prodi' => 'required|string|max:100',
            'jenjang'    => 'required|in:D3,S1,S2,S3',
            'status'     => 'required|in:aktif,nonaktif',
        ], [
            'kode_prodi.required' => 'Kode prodi wajib diisi.',
            'kode_prodi.unique'   => 'Kode prodi sudah ada.',
            'nama_prodi.required' => 'Nama prodi wajib diisi.',
            'jenjang.required'    => 'Jenjang wajib dipilih.',
            'jenjang.in'          => 'Jenjang tidak valid.',
            'status.required'     => 'Status wajib dipilih.',
        ]);

        Prodi::create($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    /**
     * show() — Tampilkan detail prodi beserta mahasiswanya
     * GET /prodi/{prodi}
     */
    public function show(Prodi $prodi)
    {
        $prodi->load(['mahasiswas' => function ($q) {
            $q->orderBy('nama')->paginate(10);
        }]);

        $mahasiswas = $prodi->mahasiswas()->orderBy('nama')->paginate(10);

        return view('prodi.show', compact('prodi', 'mahasiswas'));
    }

    /**
     * edit() — Tampilkan form edit prodi
     * GET /prodi/{prodi}/edit
     */
    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    /**
     * update() — Update data prodi
     * PUT /prodi/{prodi}
     */
    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:10|unique:prodis,kode_prodi,' . $prodi->id,
            'nama_prodi' => 'required|string|max:100',
            'jenjang'    => 'required|in:D3,S1,S2,S3',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    /**
     * destroy() — Hapus prodi
     * DELETE /prodi/{prodi}
     */
    public function destroy(Prodi $prodi)
    {
        // Cek apakah masih ada mahasiswa
        if ($prodi->mahasiswas()->count() > 0) {
            return redirect()->route('prodi.index')
                ->with('error', 'Tidak dapat menghapus prodi yang masih memiliki mahasiswa.');
        }

        $prodi->delete();

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
