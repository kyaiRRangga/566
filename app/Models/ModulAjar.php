<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModulAjar extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope('owner', function (Builder $builder) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            if ($user->isAdmin()) {
                return;
            }
            if ($user->isGuru()) {
                $builder->where('guru_id', $user->id);
            }
        });
    }

    protected $fillable = [
        'guru_id',
        'materi_id',
        'mata_pelajaran',
        'jurusan',
        'penyusun',
        'institusi',
        'tahun_penyusunan',
        'alokasi_waktu',
        'jenjang_sekolah',
        'kompetensi_awal',
        'profil_pelajar_pancasila',
        'sarana_prasarana',
        'target_peserta_didik',
        'tujuan_pembelajaran',
        'kegiatan_pembelajaran',
        'asesmen',
        'pengayaan_remedial',
        'lkpd_file',
        'link_lampiran',
    ];

    protected $casts = [
        'profil_pelajar_pancasila' => 'array',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }

    public function pertemuans(): HasMany
    {
        return $this->hasMany(Pertemuan::class, 'modul_ajar_id');
    }
}
