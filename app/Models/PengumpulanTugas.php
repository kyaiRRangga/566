<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope('siswa', function (Builder $builder) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            if ($user->isAdmin()) {
                return;
            }
            if ($user->isSiswa()) {
                $builder->where('siswa_id', $user->id);
            }
        });
    }

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_VALID = 'valid';

    public const STATUS_TIDAK_VALID = 'tidak_valid';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_VALID => 'Valid',
            self::STATUS_TIDAK_VALID => 'Tidak Valid',
        ];
    }

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'status_validasi',
        'catatan_guru',
        'komentar_siswa',
        'nilai',
        'link_gdrive',
    ];

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
