@props([
    'variant' => 'primary', // primary | secondary | ghost | danger
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5 text-label font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';

    $variants = [
        'primary' => 'bg-primary text-white shadow-sm hover:-translate-y-px hover:bg-primary-hover hover:shadow-md disabled:translate-y-0 disabled:bg-border disabled:text-text-muted disabled:shadow-none',
        'secondary' => 'border border-border bg-surface-white text-text-secondary hover:-translate-y-px hover:border-primary/30 hover:bg-surface-muted hover:shadow-sm disabled:translate-y-0 disabled:opacity-50',
        'ghost' => 'bg-transparent text-primary hover:bg-primary/5 disabled:text-text-muted',
        'danger' => 'border border-danger-text/30 bg-surface-white text-danger-text hover:bg-danger-bg disabled:opacity-50',
        'success' => 'bg-success-action text-white shadow-sm hover:-translate-y-px hover:brightness-110 disabled:translate-y-0 disabled:opacity-50',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href && !$disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($disabled) disabled @endif
        {{ $attributes->merge(['class' => $classes . ($disabled ? ' cursor-not-allowed' : ' cursor-pointer')]) }}
    >
        {{ $slot }}
    </button>
@endif

{{--
    Contoh pakai:
    <x-button variant="primary">Kirim Laporan</x-button>
    <x-button variant="secondary" href="/beranda">Batal</x-button>
    <x-button variant="primary" disabled>Memproses...</x-button>
--}}
