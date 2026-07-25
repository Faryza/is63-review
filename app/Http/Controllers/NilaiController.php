<?php
 
namespace App\Http\Controllers;
 
use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
 
class NilaiController extends Controller
{
    /**
     * index() — Daftar semua nilai dengan filter
     * GET /nilai
     */
    public function index(Request $request)
    {
        $query = Nilai::with(['mahasiswa.prodi']);
 
        // Filter berdasarkan mahasiswa
        if ($request->filled('mahasiswa_id')) {
            $query->where('mahasiswa_id', $request->mahasiswa_id);
        }
 
        // Filter berdasarkan semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
 
        // Filter berdasarkan tahun akademik
        if ($request->filled('tahun_akademik')) {
            $query->where('tahun_akademik', $request->tahun_akademik);
        }
 
        // Filter berdasarkan matakuliah
        if ($request->filled('kode_mk')) {
            $query->where('kode_mk', $request->kode_mk);
        }
 
        $nilais      = $query->orderBy('tahun_akademik', 'desc')
                             ->orderBy('semester')
                             ->paginate(15)
                             ->withQueryString();
 
        $mahasiswas  = Mahasiswa::orderBy('nama')->get();
        $matakuliahs = Nilai::select('kode_mk', 'nama_mk')->distinct()->orderBy('nama_mk')->get();
 
        return view('nilai.index', compact('nilais', 'mahasiswas', 'matakuliahs'));
    }
 
    /**
     * create() — Form tambah nilai
     * GET /nilai/create
     * Bisa menerima query param ?mahasiswa_id=X untuk pre-fill mahasiswa
     */
    public function create(Request $request)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $selectedMahasiswa = null;

        if ($request->filled('mahasiswa_id')) {
            $selectedMahasiswa = Mahasiswa::find($request->mahasiswa_id);
        }

        return view('nilai.create', compact('mahasiswas', 'selectedMahasiswa'));
    }
 
    /**
     * store() — Simpan nilai baru
     * POST /nilai
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id'   => 'required|exists:mahasiswas,id',
            'kode_mk'        => 'required|string|max:10',
            'nama_mk'        => 'required|string|max:100',
            'sks'            => 'required|integer|min:1|max:6',
            'nilai_angka'    => 'required|numeric|min:0|max:100',
            'nilai_huruf'    => 'required|in:A,B,C,D,E',
            'semester'       => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|integer|min:2000',
        ], [
            'mahasiswa_id.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_id.exists'   => 'Mahasiswa tidak ditemukan.',
            'kode_mk.required'      => 'Kode mata kuliah wajib diisi.',
            'nama_mk.required'      => 'Nama mata kuliah wajib diisi.',
            'sks.required'          => 'SKS wajib diisi.',
            'nilai_angka.required'  => 'Nilai angka wajib diisi.',
            'nilai_huruf.required'  => 'Nilai huruf wajib dipilih.',
            'semester.required'     => 'Semester wajib diisi.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
        ]);

        Nilai::create($validated);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil ditambahkan.');
    }
 
    /**
     * show() — Detail nilai (redirect ke mahasiswa)
     * GET /nilai/{nilai}
     */
    public function show(Nilai $nilai)
    {
        $nilai->load('mahasiswa.prodi');
        return view('nilai.show', compact('nilai'));
    }
 
    /**
     * edit() — Form edit nilai
     * GET /nilai/{nilai}/edit
     */
    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        return view('nilai.edit', compact('nilai', 'mahasiswas'));
    }
 
    /**
     * update() — Update nilai
     * PUT /nilai/{nilai}
     */
    public function update(Request $request, Nilai $nilai)
    {
        $validated = $request->validate([
            'mahasiswa_id'   => 'required|exists:mahasiswas,id',
            'kode_mk'        => 'required|string|max:10',
            'nama_mk'        => 'required|string|max:100',
            'sks'            => 'required|integer|min:1|max:6',
            'nilai_angka'    => 'required|numeric|min:0|max:100',
            'nilai_huruf'    => 'required|in:A,B,C,D,E',
            'semester'       => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|integer|min:2000',
        ]);

        $nilai->update($validated);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }
 
    /**
     * destroy() — Hapus nilai
     * DELETE /nilai/{nilai}
     */
    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus.');
    }
}
