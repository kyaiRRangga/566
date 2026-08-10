<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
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

    public const STATUS_HADIR = 'hadir';

    public const STATUS_SAKIT = 'sakit';

    public const STATUS_IZIN = 'izin';

    public const STATUS_ALPA = 'alpa';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_HADIR => 'Hadir',
            self::STATUS_SAKIT => 'Sakit',
            self::STATUS_IZIN => 'Izin',
            self::STATUS_ALPA => 'Alpa',
        ];
    }

    protected $fillable = [
        'pertemuan_id',
        'siswa_id',
        'status',
        'keterangan',
    ];

    public function pertemuan(): BelongsTo
    {
        return $this->belongsTo(Pertemuan::class, 'pertemuan_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
