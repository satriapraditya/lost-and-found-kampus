@props([
    'title',
    'location',
    'timestamp',
    'status' => 'tersedia', // tersedia | diklaim
    'imageUrl' => null,
    'href' => '#',
    'variant' => 'normal', // normal | selected | unavailable
])

@php
    $isUnavailable = $variant === 'unavailable' || $status === 'diklaim';
    $ringClass = $variant === 'selected' ? 'ring-2 ring-primary' : '';

    // Otomatis ubah path relatif database ke asset storage, abaikan jika sudah berupa URL lengkap
    $imageSrc = $imageUrl;
    if ($imageUrl && !preg_match('/^http(s)?:\/\//', $imageUrl)) {
        $imageSrc = asset('storage/' . ltrim($imageUrl, '/'));
    }
@endphp

<article class="group flex flex-col overflow-hidden rounded-xl border border-border bg-surface-white shadow-card transition-all duration-200 {{ $ringClass }} {{ $isUnavailable ? 'opacity-75' : 'hover:-translate-y-1 hover:shadow-lg' }}">
    <div data-image-frame class="relative aspect-[4/3] w-full overflow-hidden bg-gradient-to-br from-primary/10 via-accent/5 to-surface-muted">
        @if ($imageUrl)
            <img data-image-fallback src="{{ $imageSrc }}" alt="{{ $title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
            <div data-image-placeholder class="absolute inset-0 hidden items-center justify-center bg-gradient-to-br from-primary/10 via-accent/5 to-surface-muted text-small font-medium text-text-muted">
                Foto tidak tersedia
            </div>
        @else
            <div data-image-placeholder class="absolute inset-0 flex items-center justify-center text-small font-medium text-text-muted">
                Foto tidak tersedia
            </div>
        @endif
    </div>

    <div class="flex flex-col gap-4 p-5">
        <div class="flex items-center justify-between">
            <x-status-badge :status="$status" />
            <span class="text-caption text-text-muted">{{ $timestamp }}</span>
        </div>

        <div class="flex flex-col gap-1.5">
            <p class="truncate text-card-title font-bold text-text">{{ $title }}</p>
            <div class="flex items-center gap-1.5 text-small text-text-secondary">
                <span aria-hidden="true">📍</span>
                <span class="truncate">{{ $location }}</span>
            </div>
        </div>
    </div>

    @if ($isUnavailable)
        <div class="flex items-center justify-between bg-surface-muted px-5 py-3 text-small font-semibold text-text-muted cursor-not-allowed">
            Sudah Diklaim
        </div>
    @else
        <a href="{{ $href }}" class="flex items-center justify-between border-t border-border bg-primary/5 px-5 py-3 text-small font-semibold text-primary transition-colors hover:bg-primary/10">
            Detail Selengkapnya
        </a>
    @endif
</article>

{{--
    Contoh cara pakai di halaman index/beranda:
    <x-card
        :title="$item->title"
        :location="$item->location"
        :timestamp="$item->created_at->diffForHumans()"
        :status="$item->status"
        :image-url="$item->image"
        :href="route('barang.detail', $item->id)"
    />
--}}