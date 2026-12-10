@props([
    'label',
    'value',
    'icon' => 'chart',
    'hint' => null,
])

<div class="group flex items-start justify-between gap-3 rounded-xl border border-border bg-surface-white p-5 shadow-card transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
    <div class="flex min-w-0 flex-col gap-1">
        <p class="text-small font-medium text-text-secondary">{{ $label }}</p>
        <p class="text-[28px] font-extrabold leading-tight tracking-tight text-primary">{{ $value }}</p>
        @if ($hint)
            <p class="text-caption text-text-muted">{{ $hint }}</p>
        @endif
    </div>
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-white">
        <x-admin.icon :name="$icon" />
    </div>
</div>

{{--
    Contoh pakai:
    <x-admin.stat-card label="Barang Hilang" :value="12" icon="search" hint="3 dilaporkan bulan ini" />
--}}
