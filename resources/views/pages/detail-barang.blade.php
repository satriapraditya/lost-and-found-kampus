<x-layouts.app title="{{ $item->title }}" active="beranda">

    <section class="w-full px-4 py-8 sm:px-8 sm:py-10 lg:px-20 lg:py-14">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6">

            {{-- Breadcrumb --}}
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-small text-text-secondary" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
                <span aria-hidden="true">›</span>
                <span>{{ ucfirst($item->kategori) }}</span>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-primary">{{ $item->title }}</span>
            </nav>

            @if (session('success'))
                <div class="rounded-lg border border-success-text bg-success-bg p-4 text-success-text" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-col gap-6 rounded-2xl border border-border bg-surface-white p-5 shadow-card sm:p-8 lg:flex-row lg:gap-8">

                {{-- Kolom foto --}}
                <div class="flex min-w-0 flex-1 flex-col gap-4">
                    <div data-image-frame class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-gradient-to-br from-primary/10 via-accent/5 to-surface-muted lg:aspect-auto lg:h-[400px]">
                        @if ($item->image_url)
                            <img data-image-fallback src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover" />
                            <div data-image-placeholder class="absolute inset-0 hidden items-center justify-center text-small font-medium text-text-muted">Foto tidak tersedia</div>
                        @else
                            <div data-image-placeholder class="absolute inset-0 flex items-center justify-center text-small font-medium text-text-muted">Foto tidak tersedia</div>
                        @endif
                    </div>
                    @if (!empty($item->thumbnails))
                        <div class="flex flex-wrap gap-3">
                            @foreach ($item->thumbnails as $i => $thumb)
                                <button data-image-frame type="button" class="relative h-[60px] w-20 overflow-hidden rounded-lg border-2 {{ $i === 0 ? 'border-primary' : 'border-border' }}">
                                    <img data-image-fallback src="{{ $thumb }}" alt="" class="h-full w-full object-cover" />
                                    <span data-image-placeholder class="absolute inset-0 hidden items-center justify-center bg-surface-muted text-[9px] text-text-muted">Foto tidak tersedia</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Kolom info --}}
                <div class="flex min-w-0 flex-1 flex-col gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$item->status" />
                            <span class="rounded-full bg-primary/10 px-3 py-1 text-caption font-bold uppercase tracking-wide text-primary">{{ $item->kategori }}</span>
                        </div>
                        <h1 class="break-words text-[24px] font-extrabold leading-tight text-text sm:text-[28px]">{{ $item->title }}</h1>
                    </div>

                    <hr class="border-border" />

                    <div class="flex flex-col gap-4">
                        <div class="flex gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-surface" aria-hidden="true">📍</div>
                            <div class="min-w-0">
                                <p class="text-caption text-text-secondary">Lokasi Ditemukan</p>
                                <p class="break-words text-body font-semibold text-text">{{ $item->location }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-surface" aria-hidden="true">🕒</div>
                            <div class="min-w-0">
                                <p class="text-caption text-text-secondary">Tanggal Ditemukan</p>
                                <p class="break-words text-body font-semibold text-text">{{ $item->found_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-surface" aria-hidden="true">👤</div>
                            <div class="min-w-0">
                                <p class="text-caption text-text-secondary">Dilaporkan Oleh</p>
                                <p class="break-words text-body font-semibold text-text">{{ $item->reporter_name }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="border-border" />

                    <div class="flex flex-col gap-2">
                        <p class="text-label font-semibold text-text">Deskripsi / Ciri-ciri:</p>
                        <p class="text-label leading-relaxed text-text-secondary">{{ $item->description }}</p>
                    </div>

                    {{-- CTA: state tersedia vs sudah diklaim --}}
                    <div class="flex flex-col gap-3">
                        @if ($hasApprovedClaim)
                            <div class="flex flex-col gap-3 rounded-xl border border-success-text/25 bg-success-bg p-4">
                                <p class="text-small font-semibold text-success-text">
                                    Klaim Anda disetujui. Hubungi pelapor untuk mengatur serah terima.
                                </p>
                                @if ($reporterWhatsappUrl)
                                    <x-button variant="primary" :href="$reporterWhatsappUrl" target="_blank" rel="noopener noreferrer" class="w-full">
                                        Hubungi pelapor via WhatsApp
                                    </x-button>
                                @else
                                    <p class="text-small text-text-secondary">Nomor WhatsApp pelapor belum tersedia.</p>
                                @endif
                            </div>
                        @elseif (in_array($item->status, ['diklaim', 'selesai'], true))
                            <x-button variant="secondary" disabled class="w-full justify-center opacity-60">
                                {{ $item->status === 'selesai' ? 'Penyerahan Barang Selesai' : 'Barang Sudah Diklaim' }}
                            </x-button>
                        @elseif ($item->status === 'tersedia')
                            <x-button variant="primary" href="{{ route('klaim.create', $item->id) }}" class="w-full justify-center">
                                Klaim Barang Ini
                            </x-button>
                        @else
                            <x-button variant="secondary" disabled class="w-full justify-center opacity-60">
                                {{ $item->status === 'ditolak' ? 'Laporan Ditolak' : 'Menunggu Verifikasi Admin' }}
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.app>

{{--
    Controller (contoh):
    Route::get('/barang/{id}', function ($id) {
        $item = \App\Models\Barang::findOrFail($id);
        return view('pages.detail-barang', ['item' => $item]);
    })->name('barang.detail');
--}}
