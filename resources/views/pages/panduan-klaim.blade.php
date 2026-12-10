<x-layouts.app title="Panduan Klaim" active="beranda">
    <section class="w-full px-4 py-8 sm:px-8 sm:py-10 lg:px-20 lg:py-14">
        <div class="mx-auto flex max-w-[800px] flex-col gap-6">
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-small text-text-secondary" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
                <span aria-hidden="true">›</span>
                <span class="font-semibold text-primary">Panduan Klaim</span>
            </nav>

            <div class="flex flex-col gap-5 rounded-lg border border-border bg-surface-white p-5 shadow-card sm:p-8">
                <div class="flex flex-col gap-2">
                    <h1 class="text-h2 font-bold text-text">Panduan Klaim Barang</h1>
                    <p class="text-label leading-relaxed text-text-secondary">
                        Ikuti langkah berikut untuk mengajukan klaim barang temuan melalui Campus Find.
                    </p>
                </div>

                <ol class="flex list-decimal flex-col gap-4 pl-5 text-label leading-relaxed text-text-secondary marker:font-bold marker:text-primary">
                    <li>Masuk ke akun Campus Find. Jika belum memiliki akun, daftarkan akun terlebih dahulu.</li>
                    <li>Buka halaman Semua Temuan, pilih barang berstatus tersedia yang Anda yakini milik Anda, lalu tekan tombol Klaim Barang Ini.</li>
                    <li>Isi ciri khusus yang tidak ditampilkan secara publik sebagai bukti kepemilikan, serta nomor WhatsApp yang dapat dihubungi.</li>
                    <li>Kirim pengajuan dan pantau statusnya melalui halaman Riwayat atau Notifikasi. Admin akan memverifikasi klaim sebelum barang diserahkan.</li>
                </ol>

                <div class="rounded-md border border-primary bg-primary/10 p-4 text-small leading-relaxed text-primary">
                    Jangan cantumkan bukti kepemilikan rahasia di kolom komentar atau bagikan kepada orang lain. Berikan bukti tersebut hanya melalui formulir klaim.
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <x-button variant="primary" href="{{ route('beranda') }}">Lihat Semua Temuan</x-button>
                    <a href="https://wa.me/6287713410049?text=Halo%20Admin%20Campus%20Find%2C%20saya%20ingin%20bertanya%20tentang%20klaim%20barang." target="_blank" rel="noopener noreferrer" class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-border px-5 py-2.5 text-label font-semibold text-text-secondary transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                        Hubungi Admin
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
