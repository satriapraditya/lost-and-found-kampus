<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Campus Find</title>
    <x-brand-favicon />
    <x-google-fonts />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-auth-page class="auth-page min-h-screen font-sans text-slate-900 antialiased">

    {{-- Navbar Minimal --}}
    <header class="auth-glass-header w-full border-b">
        <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <x-brand-mark class="h-8 w-8 shrink-0" />
                <span class="flex flex-col leading-tight">
                    <span class="font-extrabold text-white">Campus Find</span>
                    <span class="text-[10px] font-semibold tracking-wider text-cyan-100/90">LOST &amp; FOUND</span>
                </span>
            </a>
            <a href="{{ route('beranda') }}" class="rounded-lg border border-white/30 bg-white/10 px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70 sm:px-4 sm:text-sm">
                Kembali ke Beranda
            </a>
        </div>
    </header>

    {{-- Form Container --}}
    <main class="flex min-h-[calc(100vh-72px)] items-center justify-center p-4 sm:p-8">
        <div class="auth-glass-card grid w-full max-w-xl overflow-hidden rounded-3xl border lg:max-w-6xl lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            <x-auth-campus-panel />
            <section class="auth-form-panel p-6 sm:p-8 lg:p-10">
                <div class="mx-auto w-full max-w-lg">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h1>
                <p class="mt-2 text-sm text-slate-500">Lengkapi data diri Anda untuk menggunakan layanan Lost & Found.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf
                
                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                    @error('name')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                {{-- NIM / NIP --}}
                <div>
                    <label for="nim" class="block text-sm font-semibold text-slate-700 mb-1">NIM / Nomor Induk Pegawai</label>
                    <input id="nim" name="nim" type="text" value="{{ old('nim') }}" required placeholder="Masukkan NIM atau NIP (Untuk Admin/Dosen)"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                    @error('nim')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="study_program" class="block text-sm font-semibold text-slate-700 mb-1">Program Studi</label>
                    <input id="study_program" name="study_program" type="text" value="{{ old('study_program') }}" required placeholder="Masukkan program studi"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                    @error('study_program')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="20" placeholder="08xxxxxxxxxx"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                    @error('phone')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                {{-- Email Institusi --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Institusi / Kampus</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="mahasiswa@kampus.ac.id"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                    @error('email')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                {{-- Password Grid --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required minlength="8" placeholder="Buat kata sandi"
                                   class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                            @error('password')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi" 
                                   class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                        </div>
                    </div>
                </div>

                {{-- Syarat & Ketentuan --}}
                <div class="pt-2">
                    <label class="flex items-start gap-3">
                        <input type="checkbox" name="terms" value="1" required class="mt-1 h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary">
                        <span class="text-sm text-slate-600 leading-relaxed">Saya menyetujui Syarat & Ketentuan Penggunaan Sistem Lost & Found Kampus</span>
                    </label>
                    @error('terms')<p class="mt-1 text-xs font-medium text-danger-text">{{ $message }}</p>@enderror
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="mt-4 w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:-translate-y-px hover:bg-primary-hover hover:shadow-md focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                    Daftar Akun
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-hover hover:underline">Masuk di sini</a>
            </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>