@php
    $user = auth()->user();
    if (! $user) {
        return;
    }

    $role = $user->role;
    $color = match ($role) {
        'admin' => 'bg-pink-500/15 text-pink-400 ring-pink-500/30',
        'guru' => 'bg-blue-500/15 text-blue-400 ring-blue-500/30',
        'siswa' => 'bg-emerald-500/15 text-emerald-400 ring-emerald-500/30',
        default => 'bg-gray-500/15 text-gray-400 ring-gray-500/30',
    };
    $label = match ($role) {
        'admin' => 'ADMIN',
        'guru' => 'GURU',
        'siswa' => 'SISWA',
        default => strtoupper($role),
    };
    $initials = collect(explode(' ', $user->name))
        ->filter()
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<div class="fi-role-badge flex items-center gap-2 text-sm">
    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold tracking-wide ring-1 {{ $color }}">
        {{ $label }}
    </span>
    <span class="fi-avatar flex h-8 w-8 items-center justify-center rounded-full bg-primary-500 text-xs font-bold text-white">
        {{ $initials }}
    </span>
</div>
