<footer class="w-full border-t-2 border-primary/10 bg-surface-white">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-6 px-4 pb-10 pt-10 sm:px-8 lg:px-20 lg:pt-12">
        <div class="grid grid-cols-1 gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.5fr)_repeat(3,minmax(0,1fr))]">
            <div class="flex flex-col gap-3">
                <a href="{{ route('beranda') }}" class="flex w-fit items-center gap-2.5">
                    <x-brand-mark class="h-9 w-9 shrink-0" />
                    <span class="flex flex-col leading-tight">
                        <span class="text-[16px] font-extrabold text-text">Campus Find</span>
                        <span class="text-[11px] font-medium tracking-wide text-primary">LOST &amp; FOUND</span>
                    </span>
                </a>
                <p class="text-small leading-relaxed text-text-secondary">
                    Sistem Informasi Layanan Lost &amp; Found Terpadu Universitas Negeri Yogyakarta. Membantu mahasiswa dan civitas akademika menemukan kembali barang-barang berharga yang hilang di area kampus.
                </p>
            </div>

            <div class="flex flex-col gap-3 text-small">
                <span class="font-bold uppercase text-text">Layanan</span>
                <a href="{{ route('beranda') }}" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">Semua Temuan</a>
                <a href="{{ route('lapor.create') }}" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">Laporkan Barang</a>
                <a href="{{ route('panduan.klaim') }}" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">Panduan Klaim</a>
            </div>
            <div class="flex flex-col gap-3 text-small">
                <span class="font-bold uppercase text-text">Kampus</span>
                <a href="https://ft.uny.ac.id/" target="_blank" rel="noopener noreferrer" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">Fakultas Teknik</a>
                <a href="https://www.uny.ac.id/" target="_blank" rel="noopener noreferrer" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">Universitas Negeri Yogyakarta</a>
            </div>
            <div class="flex flex-col gap-3 text-small">
                <span class="font-bold uppercase text-text">Kontak</span>
                <a href="https://wa.me/6287713410049?text=Halo%20Admin%20Campus%20Find%2C%20saya%20ingin%20bertanya%20tentang%20barang%20hilang%20atau%20temuan." target="_blank" rel="noopener noreferrer" class="text-text-secondary underline decoration-transparent underline-offset-4 transition-colors hover:text-primary hover:decoration-current focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">WhatsApp Admin</a>
                <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=helpdesk%40campusfind.ac.id&amp;su=Pertanyaan%20Campus%20Find" target="_blank" rel="noopener noreferrer" aria-label="Tulis email ke helpdesk Campus Find melalui Gmail" class="break-all cursor-pointer text-text-secondary transition-colors hover:text-primary hover:underline hover:underline-offset-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary sm:break-normal">helpdesk@campusfind.ac.id</a>
            </div>
        </div>

        <hr class="border-border" />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-small text-text-muted">© {{ date('Y') }} Campus Find Universitas. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex items-center gap-3">
                <a
                    href="https://www.instagram.com/fbiyaaldn?srtk=NDNnanN4a2sxNzI0&amp;utm_source=qr"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Instagram Campus Find"
                    class="flex h-10 w-10 items-center justify-center rounded-xl text-text-muted transition-all hover:-translate-y-0.5 hover:bg-primary/10 hover:text-primary hover:shadow-sm"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8" />
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" />
                    </svg>
                </a>
                <a
                    href="https://x.com/"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="X (Twitter) Campus Find"
                    class="flex h-10 w-10 items-center justify-center rounded-xl text-text-muted transition-all hover:-translate-y-0.5 hover:bg-accent/15 hover:text-accent-strong hover:shadow-sm"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.5L5.4 22H2.2l7.3-8.4L1.8 2h6.4l4.5 6.9L18.9 2Zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20Z" />
                    </svg>
                </a>
                <a
                    href="https://www.facebook.com/"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Facebook Campus Find"
                    class="flex h-10 w-10 items-center justify-center rounded-xl text-text-muted transition-all hover:-translate-y-0.5 hover:bg-primary/10 hover:text-primary hover:shadow-sm"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.3v3.2h2.8V22h3.4Z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>
