<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';
    protected $fillable = [
        'prodi_id',
        'nim',
        'nama',
        'email',
        'angkatan',
        'status',
        'no_hp',
        'alamat',
        'foto',
    ];
    protected $casts = [
        'angkatan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===== RELASI =====
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }

    // ===== SCOPE =====
    /**
     * Scope pencarian nama atau NIM
     * Dipanggil dengan: $query->cari($keyword)
     */
    public function scopeCari($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('nim', 'like', "%{$keyword}%");
        });
    }

    // ===== ACCESSOR =====
    /**
     * Foto URL Accessor
     * Akses: $mahasiswa->foto_url
     */
    protected function fotoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->foto)) {
                    return \Illuminate\Support\Facades\Storage::url($this->foto);
                }
                return asset('img/undraw_profile.svg');
            }
        );
    }
}
