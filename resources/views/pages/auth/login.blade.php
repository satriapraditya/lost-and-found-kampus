<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - Campus Find</title>
    <x-brand-favicon />
    <x-google-fonts />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body data-auth-page class="auth-page min-h-screen font-sans text-slate-900 antialiased">

    {{-- Navbar Minimal --}}
    <header class="auth-glass-header w-full border-b">

        <div
            class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            {{-- Logo --}}
            <a
                href="{{ route('beranda') }}"
                class="flex items-center gap-2.5"
            >
                <x-brand-mark class="h-8 w-8 shrink-0" />
                <span class="flex flex-col leading-tight">
                    <span class="font-extrabold text-white">Campus Find</span>
                    <span class="text-[10px] font-semibold tracking-wider text-cyan-100/90">LOST &amp; FOUND</span>
                </span>
            </a>


            {{-- Kembali ke Beranda --}}
            <a
                href="{{ route('beranda') }}"
                class="rounded-lg border border-white/30 bg-white/10 px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70 sm:px-4 sm:text-sm"
            >
                Kembali ke Beranda
            </a>

        </div>

    </header>


    {{-- Form Container --}}
    <main
        class="flex min-h-[calc(100vh-72px)] items-center justify-center p-4 sm:p-8"
    >
        <div
            class="auth-glass-card grid w-full max-w-lg overflow-hidden rounded-3xl border lg:max-w-6xl lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]"
        >
            <x-auth-campus-panel />
            <section class="auth-form-panel p-6 sm:p-8 lg:p-10">
                <div class="mx-auto w-full max-w-md">

            {{-- Judul --}}
            <div class="mb-8 text-center">

                <h1 class="text-2xl font-bold text-slate-900">
                    Masuk ke Akun Kampus
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Gunakan email institusi atau NIM untuk masuk.
                </p>

            </div>


            {{-- =========================================
                 PILIHAN JENIS AKUN
                 ========================================= --}}

            <div
                class="mb-6 grid grid-cols-2 rounded-lg border border-slate-200 bg-slate-50 p-1"
            >

                {{-- USER --}}
                <button
                    type="button"
                    id="userTab"
                    onclick="switchRole('user')"
                    class="rounded-md bg-primary px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition"
                >
                     User
                </button>


                {{-- ADMIN --}}
                <button
                    type="button"
                    id="adminTab"
                    onclick="switchRole('admin')"
                    class="rounded-md px-3 py-2.5 text-sm font-semibold text-slate-500 transition hover:text-primary"
                >
                    Administrator
                </button>

            </div>

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-lg border border-danger-text/20 bg-danger-bg px-4 py-3 text-sm text-danger-text">
                        {{ $errors->first() }}
                    </div>
                @endif


                {{-- Menyimpan jenis akun --}}
                <input
                    type="hidden"
                    name="role"
                    id="role"
                    value="{{ old('role', $activeRole) }}"
                >


                {{-- Email / NIM --}}
                <div>
                    <label id="identifierLabel" for="identifier" class="block text-sm font-semibold text-slate-700 mb-1">Email Kampus / NIM</label>
                    <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required placeholder="mahasiswa@kampus.ac.id atau 240511..." 
                           class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                </div>


                {{-- Password --}}
                <div>

                    <label
                        for="password"
                        class="mb-1 block text-sm font-semibold text-slate-700"
                    >
                        Kata Sandi
                    </label>


                    <div class="relative">

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm placeholder-slate-400 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500"
                        >


                        {{-- Tombol lihat password --}}
                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary"
                        >

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                />

                            </svg>

                        </button>

                    </div>

                </div>


                {{-- Remember Me & Forgot Password --}}
                <div
                    class="flex items-center justify-between"
                >

                    <label
                        class="flex items-center gap-2"
                    >

                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary"
                        >

                        <span class="text-sm text-slate-600">
                            Ingat Saya
                        </span>

                    </label>
                    <a href="#" class="text-sm font-semibold text-primary hover:text-primary-hover underline-offset-2 hover:underline">Lupa Kata Sandi?</a>
                </div>


                {{-- Submit Button --}}
                <button
                    type="submit"
                    id="loginButton"
                    class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:-translate-y-px hover:bg-primary-hover hover:shadow-md focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                >
                    Masuk
                </button>

            </form>


            {{-- Register --}}
            <div
                id="registerSection"
                class="mt-8 text-center text-sm text-slate-600"
            >

                Belum punya akun?

                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-primary hover:text-primary-hover hover:underline"
                >
                    Daftar Sekarang
                </a>

            </div>

                </div>
            </section>
        </div>
    </main>


    {{-- =========================================
         JAVASCRIPT
         HANYA UNTUK PERGANTIAN USER / ADMIN
         ========================================= --}}

    <script>

        function switchRole(role) {

            // Ambil elemen
            const userTab =
                document.getElementById('userTab');

            const adminTab =
                document.getElementById('adminTab');

            const roleInput =
                document.getElementById('role');

            const identifierLabel =
                document.getElementById('identifierLabel');

            const identifierInput =
                document.getElementById('identifier');

            const loginButton =
                document.getElementById('loginButton');

            const registerSection =
                document.getElementById('registerSection');


            // =====================================
            // JIKA USER DIPILIH
            // =====================================

            if (role === 'user') {

                // Menyimpan role
                roleInput.value = 'user';


                // Tab User aktif
                userTab.className =
                    "rounded-md bg-primary px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition";


                // Tab Admin tidak aktif
                adminTab.className =
                    "rounded-md px-3 py-2.5 text-sm font-semibold text-slate-500 transition hover:text-primary";


                // Label kembali seperti login lama
                identifierLabel.innerText =
                    'Email Kampus / NIM';


                // Placeholder kembali seperti login lama
                identifierInput.placeholder =
                    'mahasiswa@kampus.ac.id atau 240511...';


                // Tombol kembali seperti login lama
                loginButton.innerText =
                    'Masuk';


                // Tampilkan daftar
                registerSection.style.display =
                    'block';

            }


            // =====================================
            // JIKA ADMIN DIPILIH
            // =====================================

            else {

                // Menyimpan role
                roleInput.value = 'admin';


                // Tab Admin aktif
                adminTab.className =
                    "rounded-md bg-primary px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition";


                // Tab User tidak aktif
                userTab.className =
                    "rounded-md px-3 py-2.5 text-sm font-semibold text-slate-500 transition hover:text-primary";


                // Ubah label
                identifierLabel.innerText =
                    'Email Administrator';


                // Ubah placeholder
                identifierInput.placeholder =
                    'admin@kampus.ac.id';


                // Ubah tombol
                loginButton.innerText =
                    'Masuk sebagai Administrator';


                // Admin tidak perlu daftar
                registerSection.style.display =
                    'none';

            }

        }


        // =========================================
        // SHOW / HIDE PASSWORD
        // =========================================

        function togglePassword() {

            const password =
                document.getElementById('password');


            if (password.type === 'password') {

                password.type = 'text';

            } else {

                password.type = 'password';

            }

        }

        // Setelah gagal login, buka lagi tab yang tadi dipilih
        @if (old('role', $activeRole) === 'admin')
            switchRole('admin');
        @endif

    </script>

</body>

</html>