<div class="fi-widget-welcome relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-primary-500 text-lg font-bold text-white">
                {{ collect(explode(' ', auth()->user()->name))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Welcome</p>
                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
            </div>
        </div>
        <form method="post" action="{{ \Filament\Facades\Filament::getLogoutUrl() }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                <x-heroicon-m-arrow-right-on-rectangle class="h-5 w-5" />
                Sign out
            </button>
        </form>
    </div>
</div>
