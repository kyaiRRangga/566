@php
    $record = $record ?? null;
    $file = $record?->modulAjar?->materi?->lampiran_file;
    $link = $record?->modulAjar?->materi?->lampiran_link;
    $fileUrl = filled($file) ? resolveMediaUrl($file) : null;
    $showPdf = filled($fileUrl) && isPdfUrl($fileUrl);
@endphp

@if ($showPdf)
    <x-pdf-viewer :url="$fileUrl" />
@elseif (filled($link))
    <x-iframe-preview :url="$link" />
@elseif (filled($fileUrl))
    <x-iframe-preview :url="$fileUrl" />
@else
    <div class="flex h-48 w-full items-center justify-center rounded-lg border border-dashed border-gray-300 text-sm text-gray-400 dark:border-gray-700">
        Tidak ada media untuk dipratinjau.
    </div>
@endif
