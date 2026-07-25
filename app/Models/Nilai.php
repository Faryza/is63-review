<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Nilai extends Model
{
    use HasFactory;
 
    protected $table = 'nilais';
 
    protected $fillable = [
        'mahasiswa_id',
        'kode_mk',
        'nama_mk',
        'sks',
        'nilai_angka',
        'nilai_huruf',
        'semester',
        'tahun_akademik',
    ];
 
    protected $casts = [
        'nilai_angka' => 'float',
        'sks'            => 'integer',
        'tahun_akademik' => 'integer',
    ];
 
    // ===== RELASI =====
 
    /**
     * Nilai MILIK satu Mahasiswa
     * Relasi: belongsTo
     * Akses: $nilai->mahasiswa->nama
     */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // ===== ACCESSOR =====

    /**
     * Accessor: nilai_huruf otomatis dari nilai_angka
     * Akses: $nilai->grade
     */
    protected function grade(): Attribute
    {
        return Attribute::make(
            get: function () {
                $angka = $this->nilai_angka;
                if ($angka >= 85) return 'A';
                if ($angka >= 75) return 'B';
                if ($angka >= 65) return 'C';
                if ($angka >= 55) return 'D';
                return 'E';
            }
        );
    }
}
