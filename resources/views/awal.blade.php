<x-layouts.app title="Halaman Awal">
    <section class="relative isolate flex min-h-[calc(100vh-72px)] items-center overflow-hidden bg-gradient-to-br from-surface-white via-surface to-primary/10 px-4 py-16 sm:px-8">
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 -z-10 h-80 w-80 rounded-full bg-accent/15 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 left-10 -z-10 h-72 w-72 rounded-full bg-primary/10 blur-3xl"></div>

        <div class="mx-auto w-full max-w-4xl rounded-3xl border border-border/70 bg-surface-white/90 p-8 shadow-card backdrop-blur-xl sm:p-12">
            <div class="mb-6 flex items-center gap-3">
                <x-brand-mark class="h-12 w-12 shrink-0" />
                <div class="flex flex-col leading-tight">
                    <span class="font-extrabold text-text">Campus Find</span>
                    <span class="text-caption font-semibold tracking-wider text-primary">LOST &amp; FOUND</span>
                </div>
            </div>
            <span class="inline-flex rounded-full bg-accent/15 px-3 py-1 text-caption font-bold uppercase tracking-wider text-accent-strong">Universitas Negeri Yogyakarta</span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-text sm:text-hero">Praktik Aplikasi Web</h1>
            <p class="mt-4 max-w-2xl text-body leading-relaxed text-text-secondary">Selamat datang di aplikasi web Laravel.</p>
            <p class="mt-2 text-small text-text-muted">Halaman ini dibuat menggunakan Blade.</p>
        </div>
    </section>
</x-layouts.app>
