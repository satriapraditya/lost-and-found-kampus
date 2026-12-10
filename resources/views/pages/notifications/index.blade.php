<x-layouts.app title="Notifikasi">
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-8 sm:py-10">
        <div>
            <h1 class="text-2xl font-bold text-text">Notifikasi</h1>
            <p class="mt-1 text-text-secondary">Pembaruan terkait laporan dan klaim Anda.</p>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-success-text bg-success-bg p-4 text-success-text" role="status">{{ session('success') }}</div>
        @endif

        <div class="space-y-3">
            @forelse ($notifications as $notification)
                <article class="flex flex-col gap-3 rounded-xl border border-border {{ $notification->read_at ? 'bg-surface-white' : 'bg-primary/5 ring-1 ring-primary/10' }} p-4 shadow-card transition-shadow hover:shadow-md sm:flex-row sm:items-start sm:justify-between sm:gap-4 sm:p-5">
                    <div class="min-w-0 break-words">
                        <h2 class="font-bold text-text">{{ $notification->title }}</h2>
                        <p class="mt-1 text-sm text-text-secondary">{{ $notification->message }}</p>
                        <time class="mt-2 block text-xs text-text-muted" datetime="{{ $notification->created_at->toIso8601String() }}">
                            {{ $notification->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                        </time>
                    </div>
                    @if (! $notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-primary transition-colors hover:bg-primary/10">Tandai dibaca</button>
                        </form>
                    @else
                        <span class="whitespace-nowrap text-xs text-text-muted">Sudah dibaca</span>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-border bg-surface-white px-6 py-12 text-center shadow-sm">
                    <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-primary/10 text-xl text-primary" aria-hidden="true">🔔</span>
                    <p class="font-semibold text-text">Belum ada notifikasi</p>
                    <p class="mt-1 text-small text-text-secondary">Pembaruan laporan dan klaim akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        {{ $notifications->links() }}
    </div>
</x-layouts.app>
