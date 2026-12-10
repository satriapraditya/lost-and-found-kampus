@props(['class' => 'h-10 w-10'])

@php($gradientId = 'campus-find-gradient-' . \Illuminate\Support\Str::uuid())

<svg class="{{ $class }}" viewBox="0 0 128 128" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $gradientId }}" x1="20" y1="12" x2="95" y2="119" gradientUnits="userSpaceOnUse">
            <stop stop-color="#08D4E1" />
            <stop offset=".48" stop-color="#1685E8" />
            <stop offset="1" stop-color="#A16BF1" />
        </linearGradient>
    </defs>
    <path d="M64 8 108 26a4 4 0 0 1 3 4v38c0 23-10 38-29 49l-18 11-29-16C18 102 16 87 16 68V30a4 4 0 0 1 3-4L64 8Z" fill="url(#{{ $gradientId }})" />
    <path d="M64 8 108 26v42c0 22-10 37-29 49l-15 9c22-21 34-43 34-66 0-23-13-41-34-52Z" fill="#1457C8" fill-opacity=".2" />
    <path d="m46 78-16 17" stroke="var(--color-surface-white, #fff)" stroke-linecap="round" stroke-width="13" />
    <circle cx="64" cy="60" r="28" fill="var(--color-surface-white, #fff)" />
    <path d="M47 64a18 18 0 0 1 27-17" stroke="#149FE1" stroke-linecap="round" stroke-width="3.5" />
</svg>
