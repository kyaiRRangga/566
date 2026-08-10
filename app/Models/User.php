<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public const ROLE_ADMIN = 'admin';

    public const ROLE_GURU = 'guru';

    public const ROLE_SISWA = 'siswa';

    public static function getRoles(): array
    {
        return [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_GURU => 'Guru',
            self::ROLE_SISWA => 'Siswa',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function materis(): HasMany
    {
        return $this->hasMany(Materi::class, 'guru_id');
    }

    public function modulAjars(): HasMany
    {
        return $this->hasMany(ModulAjar::class, 'guru_id');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    public function pertemuans(): HasMany
    {
        return $this->hasMany(Pertemuan::class, 'guru_id');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'guru_id');
    }

    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }

    public function presensis(): HasMany
    {
        return $this->hasMany(Presensi::class, 'siswa_id');
    }

    public function hasilQuizzes(): HasMany
    {
        return $this->hasMany(HasilQuiz::class, 'siswa_id');
    }
}
