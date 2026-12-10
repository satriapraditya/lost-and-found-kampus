<x-layouts.app title="Panel Admin">
    <main class="mx-auto max-w-6xl space-y-10 px-4 py-10">
        <div>
            <h1 class="text-2xl font-bold text-text">Panel Moderasi</h1>
            <p class="mt-1 text-text-secondary">Tinjau laporan dan klaim, lalu catat penyerahan barang.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-success-text/20 bg-success-bg p-4 font-medium text-success-text shadow-sm" role="status">{{ session('success') }}</div>
        @endif

        <section class="space-y-4">
            <div class="flex items-end justify-between gap-3">
                <h2 class="text-xl font-extrabold tracking-tight text-text">Laporan menunggu</h2>
                <span class="rounded-full bg-warning-bg px-3 py-1 text-caption font-bold text-warning-text">{{ $reports->count() }} laporan</span>
            </div>
            @forelse ($reports as $report)
                <article class="space-y-4 rounded-xl border border-border bg-surface-white p-5 shadow-card">
                    <div class="flex flex-wrap justify-between gap-4">
                        <div>
                            <h3 class="font-bold">{{ $report->item_name }}</h3>
                            <p class="text-sm text-text-secondary">{{ $report->category->name }} · {{ $report->location->name }} · {{ $report->user->name }} ({{ $report->user->email }})</p>
                            <p class="mt-2 text-sm">{{ $report->description }}</p>
                            <p class="mt-1 text-xs text-text-secondary">Tanggal ditemukan: {{ $report->event_date->format('d-m-Y') }} · WhatsApp: {{ $report->user->phone ?? 'Belum diisi' }}</p>
                            @if ($report->images->isNotEmpty())
                                <div data-image-frame class="relative mt-3 h-28 w-40 overflow-hidden rounded-lg bg-gradient-to-br from-primary/10 via-accent/5 to-surface-muted">
                                    <img data-image-fallback src="{{ \Illuminate\Support\Facades\Storage::url($report->images->first()->image_path) }}" alt="Foto {{ $report->item_name }}" class="h-full w-full object-cover">
                                    <span data-image-placeholder class="absolute inset-0 hidden items-center justify-center text-caption text-text-muted">Foto tidak tersedia</span>
                                </div>
                            @endif
                        </div>
                        <a class="text-sm font-semibold text-primary" href="{{ route('barang.detail', $report) }}">Lihat laporan</a>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PATCH')
                        <label class="min-w-[240px] flex-1 text-sm">Catatan
                            <input name="note" maxlength="2000" class="mt-1 w-full rounded border border-border px-3 py-2">
                        </label>
                        <x-button type="submit" name="status" value="approved" variant="success">Setujui</x-button>
                        <x-button type="submit" name="status" value="rejected" variant="danger">Tolak</x-button>
                    </form>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-primary/20 bg-surface-white px-5 py-8 text-center text-text-secondary shadow-sm">Tidak ada laporan yang menunggu tinjauan.</p>
            @endforelse
        </section>

        <section class="space-y-4">
            <div class="flex items-end justify-between gap-3">
                <h2 class="text-xl font-extrabold tracking-tight text-text">Klaim aktif</h2>
                <span class="rounded-full bg-primary/10 px-3 py-1 text-caption font-bold text-primary">{{ $claims->count() }} klaim</span>
            </div>
            @forelse ($claims as $claim)
                <article class="space-y-4 rounded-xl border border-border bg-surface-white p-5 shadow-card">
                    <div>
                        <h3 class="font-bold">{{ $claim->report->item_name }}</h3>
                        <p class="text-sm text-text-secondary">Pengklaim: {{ $claim->user->name }} ({{ $claim->user->email }}) · WhatsApp {{ $claim->whatsapp }}</p>
                        <p class="mt-2 text-sm"><strong>Bukti kepemilikan:</strong> {{ $claim->proof_description }}</p>
                        @if ($claim->admin_note)
                            <p class="mt-1 text-sm text-text-secondary">Catatan admin: {{ $claim->admin_note }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.claims.update', $claim) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PATCH')
                        <label class="min-w-[240px] flex-1 text-sm">Catatan
                            <input name="note" maxlength="2000" class="mt-1 w-full rounded border border-border px-3 py-2">
                        </label>
                        @if ($claim->status === 'pending')
                            <x-button type="submit" name="status" value="approved" variant="success">Setujui klaim</x-button>
                            <x-button type="submit" name="status" value="rejected" variant="danger">Tolak klaim</x-button>
                        @else
                            <x-button type="submit" name="status" value="completed" variant="primary">Tandai barang diserahkan</x-button>
                        @endif
                    </form>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-primary/20 bg-surface-white px-5 py-8 text-center text-text-secondary shadow-sm">Tidak ada klaim aktif.</p>
            @endforelse
        </section>
    </main>
</x-layouts.app>
