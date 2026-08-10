@php
    $url = $url ?? $getState?->getState() ?? null;
@endphp

@if (filled($url))
    <div class="relative w-full overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700" x-data="{ zoom: 1, page: 1, total: 1 }">
        <div class="relative overflow-auto bg-gray-900" style="height: 480px;">
            <iframe
                :style="`width: ${100 * zoom}%; height: ${100 * zoom}%;`"
                src="{{ $url }}#page={{ 1 }}"
                class="absolute inset-0 border-0"
                loading="lazy"
            ></iframe>
        </div>
        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-2 dark:border-gray-700 dark:bg-gray-800">
            <span class="text-xs font-medium text-gray-600 dark:text-gray-300">
                Halaman <span x-text="page"></span> / <span x-text="total"></span>
            </span>
            <div class="flex items-center gap-1">
                <button type="button" @click="zoom = Math.max(0.5, zoom - 0.1)" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" title="Perkecil">
                    <x-heroicon-m-minus class="h-4 w-4" />
                </button>
                <button type="button" @click="zoom = 1" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" title="Reset zoom">
                    <x-heroicon-m-magnifying-glass class="h-4 w-4" />
                </button>
                <button type="button" @click="zoom = Math.min(3, zoom + 0.1)" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" title="Perbesar">
                    <x-heroicon-m-plus class="h-4 w-4" />
                </button>
            </div>
        </div>
    </div>
@else
    <div class="flex h-48 w-full items-center justify-center rounded-lg border border-dashed border-gray-300 text-sm text-gray-400 dark:border-gray-700">
        Tidak ada file PDF untuk dipratinjau.
    </div>
@endif
