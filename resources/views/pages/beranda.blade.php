<x-layouts.app title="Beranda" active="beranda">

    {{-- Hero + Search + Filter --}}
    <section class="relative isolate w-full overflow-hidden border-b border-border bg-slate-950 px-4 pb-10 pt-10 sm:px-8 sm:pb-12 sm:pt-14 lg:px-20 lg:pb-14 lg:pt-16">
        <img
            src="{{ asset('images/campus-find-hero.png') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 h-full w-full object-cover object-[center_42%]"
        >
        <div aria-hidden="true" class="home-hero-shade pointer-events-none absolute inset-0 z-10"></div>
        <div class="relative z-20 mx-auto flex max-w-[1280px] flex-col gap-6">

            <div class="flex max-w-[720px] flex-col gap-3">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/30 bg-surface-white/90 px-3 py-1 text-caption font-bold uppercase tracking-[0.12em] text-accent-strong shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                    Lost &amp; Found Universitas Negeri Yogyakarta
                </span>
                <h1 class="text-[28px] font-extrabold leading-tight text-white sm:text-hero">
                    Temukan Kembali Barang Anda yang Hilang
                </h1>

                <p class="text-body leading-relaxed text-white/85">
                    Campus Find adalah layanan lost &amp; found digital untuk seluruh
                    civitas akademika. Kehilangan barang di kampus? Cari di daftar
                    barang temuan, atau laporkan barang yang Anda temukan lengkap
                    dengan foto dan lokasinya. Setiap laporan ditinjau admin terlebih
                    dahulu, dan barang hanya diserahkan kepada pemilik yang berhasil
                    membuktikan kepemilikannya, sehingga prosesnya aman dan terverifikasi.
                </p>
            </div>

            {{-- Form pencarian --}}
            <form
                method="GET"
                action="{{ route('beranda') }}"
                class="flex h-14 w-full max-w-[800px] items-center gap-2 rounded-2xl border border-white/70 bg-surface-white/95 pl-4 pr-2 shadow-lg shadow-slate-950/20 ring-1 ring-white/40 transition focus-within:border-primary/40 focus-within:ring-4 focus-within:ring-primary/20 sm:gap-3 sm:px-5"
            >
                <input
                    type="hidden"
                    name="kategori"
                    value="{{ request('kategori', 'semua') }}"
                />
                <input type="hidden" name="sort" value="{{ $sort }}">

                <span aria-hidden="true" class="text-text-muted">🔍</span>

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder='Cari barang (contoh: "Kunci", "iPhone", "Dompet")...'
                    aria-label="Cari barang"
                    class="min-w-0 flex-1 border-0 bg-transparent text-body text-text shadow-none focus:border-0 focus:outline-none focus:ring-0"
                />

                <x-button type="submit" variant="primary">
                    Cari
                </x-button>
            </form>

            {{-- Filter kategori --}}
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-label font-semibold text-white/85">
                    Kategori:
                </span>

                @php
                    $activeCategory = (string) request('kategori', 'semua');
                    $searchQuery = request('q');
                @endphp

                <a
                    href="{{ route('beranda', array_filter([
                        'kategori' => 'semua',
                        'q' => $searchQuery,
                        'sort' => $sort,
                    ], fn ($value) => $value !== null && $value !== '')) }}"
                    @if ($activeCategory === 'semua')
                        aria-current="page"
                    @endif
                    class="home-hero-filter rounded-full px-4 py-2 text-small font-bold transition-all {{ $activeCategory === 'semua' ? 'shadow-sm shadow-slate-950/20' : '' }}"
                >
                    Semua
                </a>

                @foreach (($categories ?? collect()) as $category)
                    @php
                        $categoryName = (string) $category->name;
                        $isActive = $activeCategory === $categoryName;
                    @endphp

                    <a
                        href="{{ route('beranda', array_filter([
                            'kategori' => $categoryName,
                            'q' => $searchQuery,
                            'sort' => $sort,
                        ], fn ($value) => $value !== null && $value !== '')) }}"
                        @if ($isActive)
                            aria-current="page"
                        @endif
                        class="home-hero-filter rounded-full px-4 py-2 text-small font-bold transition-all {{ $isActive ? 'shadow-sm shadow-slate-950/20' : '' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    {{-- Hasil pencarian --}}
    <section class="w-full px-4 py-8 sm:px-8 sm:py-12 lg:px-20">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-8">

            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                <h2 class="text-h2 font-bold text-text">
                    Semua Laporan Temuan
                </h2>

                <form method="GET" action="{{ route('beranda') }}" class="flex items-center gap-2 text-label text-text-secondary">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="kategori" value="{{ request('kategori', 'semua') }}">
                    <label for="sort" class="font-semibold">Urutkan:</label>
                    <select
                        id="sort"
                        name="sort"
                        aria-label="Urutkan daftar barang"
                        onchange="this.form.submit()"
                        class="min-w-36 rounded-xl border border-border bg-surface-white px-3 py-2 text-small font-semibold text-primary shadow-sm focus:border-primary focus:ring-4 focus:ring-primary/10"
                    >
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="terlama" @selected($sort === 'terlama')>Terlama</option>
                        <option value="nama_az" @selected($sort === 'nama_az')>Nama A-Z</option>
                        <option value="nama_za" @selected($sort === 'nama_za')>Nama Z-A</option>
                    </select>
                </form>
            </div>

            @php
                $displayItems = $items ?? collect();
            @endphp

            @forelse ($displayItems->chunk(3) as $row)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($row as $item)
                        <x-card
                            title="{{ $item->title }}"
                            location="{{ $item->location }}"
                            timestamp="{{ $item->found_at ? $item->found_at->diffForHumans() : '-' }}"
                            status="{{ $item->status }}"
                            :imageUrl="$item->image_url"
                            :href="route('barang.detail', $item->id)"
                            :variant="$item->status === 'diklaim' ? 'unavailable' : 'normal'"
                        />
                    @endforeach

                </div>
            @empty
                {{-- Tampilan ketika tidak ada hasil --}}
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-primary/20 bg-gradient-to-br from-surface-white to-primary/[0.04] px-4 py-16 text-center shadow-sm">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary/10 text-2xl text-primary" aria-hidden="true">🔎</span>

                    <p class="text-label font-semibold text-text">
                        Belum ada barang temuan yang cocok
                    </p>

                    <p class="text-small text-text-secondary">
                        Coba ubah kata kunci atau kategori pencarianmu.
                    </p>

                    <x-button
                        variant="secondary"
                        href="{{ route('beranda') }}"
                    >
                        Reset Pencarian
                    </x-button>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if (is_callable([$displayItems, 'links']))
                <nav
                    class="flex items-center justify-center gap-2"
                    aria-label="Pagination"
                >
                    {{ $displayItems->appends(request()->query())->links() }}
                </nav>
            @endif

        </div>
    </section>

    {{-- Cara kerja sistem --}}
    @php
        $steps = [
            ['title' => 'Lapor barang', 'text' => 'Unggah foto dan informasi barang temuan, lengkap dengan lokasi dan tanggal penemuan.'],
            ['title' => 'Verifikasi admin', 'text' => 'Admin memeriksa laporan. Yang sesuai ditampilkan di beranda, yang kurang jelas dikembalikan untuk diperbaiki.'],
            ['title' => 'Cari dan identifikasi', 'text' => 'Siapa saja bisa mencari barang lewat kata kunci dan kategori, lalu melihat detailnya.'],
            ['title' => 'Klaim dan serah terima', 'text' => 'Pemilik mengisi ciri khusus barang untuk diverifikasi, lalu barang diserahkan secara langsung.'],
        ];
    @endphp

    <section class="w-full px-4 pb-8 sm:px-8 sm:pb-12 lg:px-20" aria-labelledby="cara-kerja">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6">
            <h2 id="cara-kerja" class="text-center text-h2 font-bold text-text">
                Cara kerja sistem
            </h2>

            <ol class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => $step)
                    <li class="group flex flex-col gap-3 rounded-xl border border-border bg-surface-white p-6 shadow-card transition-all hover:-translate-y-1 hover:border-primary/25 hover:shadow-lg">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary/10 text-primary text-label font-extrabold" aria-hidden="true">
                            {{ $i + 1 }}
                        </span>
                        <h3 class="text-card-title font-bold text-text">
                            <span class="sr-only">Langkah {{ $i + 1 }}: </span>{{ $step['title'] }}
                        </h3>
                        <p class="text-small leading-relaxed text-text-secondary">
                            {{ $step['text'] }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

</x-layouts.app>
