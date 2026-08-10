<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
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
        'judul',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function pertanyaanQuizzes(): HasMany
    {
        return $this->hasMany(PertanyaanQuiz::class, 'quiz_id');
    }

    public function hasilQuizzes(): HasMany
    {
        return $this->hasMany(HasilQuiz::class, 'quiz_id');
    }
}
