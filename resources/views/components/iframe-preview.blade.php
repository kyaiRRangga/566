@php
    $url = $url ?? $getState?->getState() ?? null;
@endphp

@if (filled($url))
    <div class="relative w-full overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
        <iframe
            src="{{ $url }}"
            class="w-full"
            style="height: 480px;"
            loading="lazy"
            allowfullscreen
        ></iframe>
        <a
            href="{{ $url }}"
            target="_blank"
            rel="noopener"
            class="absolute top-2 right-2 inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-900/70 text-white shadow-sm transition hover:bg-gray-900"
            title="Buka di tab baru"
        >
            <x-heroicon-m-arrow-top-right-on-square class="h-5 w-5" />
        </a>
    </div>
@else
    <div class="flex h-48 w-full items-center justify-center rounded-lg border border-dashed border-gray-300 text-sm text-gray-400 dark:border-gray-700">
        Tidak ada tautan untuk dipratinjau.
    </div>
@endif
