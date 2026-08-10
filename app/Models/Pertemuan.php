<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertemuan extends Model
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
        'modul_ajar_id',
        'judul',
        'waktu_mulai',
        'is_open',
        'deskripsi',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'is_open' => 'boolean',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function modulAjar(): BelongsTo
    {
        return $this->belongsTo(ModulAjar::class, 'modul_ajar_id');
    }

    public function presensis(): HasMany
    {
        return $this->hasMany(Presensi::class, 'pertemuan_id');
    }
}
