<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    /**
     * index() — Daftar mahasiswa dengan filter dan pencarian
     * GET /mahasiswa
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::with('prodi');

        // Filter pencarian nama atau NIM
        if ($request->filled('search')) {
            $query->cari($request->search);   // menggunakan scope dari Model
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter prodi
        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }

        // Filter angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        $mahasiswas = $query->orderBy('nama')->paginate(15)->withQueryString();
        $prodis     = Prodi::orderBy('nama_prodi')->get();
        $angkatans  = Mahasiswa::select('angkatan')->distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');

        return view('mahasiswa.index', compact('mahasiswas', 'prodis', 'angkatans'));
    }

    /**
     * create() — Form tambah mahasiswa
     * GET /mahasiswa/create
     */
    public function create()
    {
        $prodis = Prodi::where('status', 'aktif')->orderBy('nama_prodi')->get();
        return view('mahasiswa.create', compact('prodis'));
    }

    /**
     * store() — Simpan mahasiswa baru
     * POST /mahasiswa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim',
            'nama'     => 'required|string|max:100',
            'email'    => 'nullable|email|max:100|unique:mahasiswas,email',
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status'   => 'required|in:aktif,cuti,lulus,DO',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'prodi_id.required' => 'Program studi wajib dipilih.',
            'prodi_id.exists'   => 'Program studi tidak ditemukan.',
            'nim.required'      => 'NIM wajib diisi.',
            'nim.unique'        => 'NIM sudah terdaftar.',
            'nama.required'     => 'Nama wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'angkatan.required' => 'Angkatan wajib diisi.',
        ]);

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * show() — Detail mahasiswa
     * GET /mahasiswa/{mahasiswa}
     */
    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['prodi', 'nilais' => function ($q) {
            $q->orderBy('tahun_akademik', 'desc')->orderBy('semester');
        }]);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * edit() — Form edit mahasiswa
     * GET /mahasiswa/{mahasiswa}/edit
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::orderBy('nama_prodi')->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    /**
     * update() — Update data mahasiswa
     * PUT /mahasiswa/{mahasiswa}
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama'     => 'required|string|max:100',
            'email'    => 'nullable|email|max:100|unique:mahasiswas,email,' . $mahasiswa->id,
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status'   => 'required|in:aktif,cuti,lulus,DO',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * destroy() — Hapus mahasiswa
     * DELETE /mahasiswa/{mahasiswa}
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Hapus foto jika ada
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
