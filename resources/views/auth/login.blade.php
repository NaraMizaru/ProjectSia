<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Toko Cahaya Bangunan - Sistem Informasi Akuntansi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        cream: '#FDF8F3',
                        cahaya: {
                            50: '#FDF8F3',
                            100: '#F6ECE1',
                            200: '#EFE3D6',
                            300: '#DEC9B4',
                            400: '#C67D38',
                            500: '#9A5B25',
                            600: '#8C735B',
                            700: '#6E5644',
                            800: '#4A2B11',
                            900: '#2C1808',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-white text-cahaya-900 font-sans antialiased min-h-screen flex">
    <div class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Panel: Branding & Store Showcase -->
        <div class="hidden lg:flex lg:col-span-7 bg-gradient-to-br from-[#F3E7D9] via-[#EDE0D0] to-[#E5D3BE] p-10 xl:p-14 flex-col justify-between border-r border-cahaya-200">
            <div>
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-cahaya-200 flex items-center justify-center text-cahaya-800">
                        <i data-lucide="warehouse" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold tracking-widest text-cahaya-500 uppercase flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cahaya-500"></span>
                            Portal Akuntansi Terpadu
                        </p>
                        <h1 class="text-3xl font-extrabold text-cahaya-900 tracking-tight">Toko Cahaya Bangunan</h1>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-white/80 border border-cahaya-200 text-xs font-semibold text-cahaya-800 mb-4 shadow-sm">
                    <i data-lucide="book-check" class="w-3.5 h-3.5 text-cahaya-500"></i>
                    <span>Sistem Informasi Akuntansi Pendapatan</span>
                </div>

                <p class="text-sm text-cahaya-700 max-w-lg leading-relaxed">
                    Pengelolaan pencatatan transaksi penjualan material, faktur piutang pelanggan, dan rekonsiliasi arus kas masuk toko secara akurat dan transparan.
                </p>
            </div>

            <!-- Showcase Card -->
            <div class="my-8 bg-white rounded-3xl p-5 shadow-xl shadow-cahaya-900/5 border border-cahaya-200/80 max-w-xl">
                <img src="{{ asset('asset/images/img-1.png') }}" class="rounded-2xl border border-cahaya-200" />
                <div class="flex items-center justify-between pt-4 px-1 text-xs">
                    <span class="flex items-center gap-2 font-medium text-cahaya-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Pusat Distribusi Bahan Bangunan & Alat Teknik
                    </span>
                    <span class="font-semibold text-cahaya-600">Toko Cahaya Bangunan ©</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between pt-4 border-t border-cahaya-300/60 text-xs text-cahaya-700">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="shield-check" class="w-4 h-4 text-cahaya-600"></i>
                    Sistem Terenkripsi & Standar Akuntansi Keuangan (SAK)
                </span>
                <span class="font-medium text-cahaya-600">Versi SIA 2.4 - Rilis Pendapatan</span>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="lg:col-span-5 bg-white p-6 sm:p-12 xl:p-16 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cahaya-100 text-cahaya-800 font-semibold border border-cahaya-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-cahaya-500"></span>
                    Akses Terbatas: ADMIN
                </span>
                <span class="text-cahaya-600 flex items-center gap-1.5">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('D, d M Y') }} • Server Aktif
                </span>
            </div>

            <div class="my-auto py-8 max-w-md w-full mx-auto">
                <h2 class="text-3xl font-extrabold text-cahaya-900 tracking-tight mb-2">Selamat Datang!</h2>
                <p class="text-sm text-cahaya-600 mb-6">
                    Silakan masukkan kredensial akun administrator Anda untuk mengelola pembukuan pendapatan dan kas toko.
                </p>

                <!-- ERD Info Box -->
                <div class="mb-6 p-4 rounded-2xl bg-cream border border-cahaya-200 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-cahaya-100 text-cahaya-800 flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </div>
                    <div class="text-xs text-cahaya-700 leading-relaxed">
                        <p class="font-bold text-cahaya-900 mb-0.5">Otorisasi Entitas ERD: ADMIN</p>
                        <p>Validasi akun terhubung dengan skema <code class="px-1 py-0.5 rounded bg-cahaya-100 font-mono text-[11px]">id_admin</code>, <code class="px-1 py-0.5 rounded bg-cahaya-100 font-mono text-[11px]">username</code>, & <code class="px-1 py-0.5 rounded bg-cahaya-100 font-mono text-[11px]">password</code>.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('auth.login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="block text-xs font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">Username atau Email</label>
                        <div class="relative">
                            <i data-lucide="user" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="login" name="login" value="{{ old('login', 'admin_cahaya') }}" required autofocus
                                placeholder="admin_cahaya"
                                class="w-full pl-10 pr-4 py-2.5 text-sm bg-cream border border-cahaya-200 rounded-xl text-cahaya-900 focus:outline-none focus:ring-2 focus:ring-cahaya-500/30 focus:border-cahaya-500">
                        </div>
                        <p class="text-[11px] text-cahaya-600 mt-1">Sesuai atribut <span class="font-mono">username</span> atau <span class="font-mono">email</span> pada basis data admin</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-cahaya-800">Password</label>
                            <span class="text-[11px] font-medium text-cahaya-500">Default: password</span>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="password" id="password" name="password" required placeholder="••••••••••"
                                class="w-full pl-10 pr-10 py-2.5 text-sm bg-cream border border-cahaya-200 rounded-xl text-cahaya-900 focus:outline-none focus:ring-2 focus:ring-cahaya-500/30 focus:border-cahaya-500">
                            <button type="button" onclick="togglePassword()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-cahaya-600 hover:text-cahaya-900">
                                <i id="eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p class="text-[11px] text-cahaya-600 mt-1">Sesuai atribut <span class="font-mono">password</span> hash enkripsi</p>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-cahaya-700 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-cahaya-300 text-cahaya-800 focus:ring-cahaya-500">
                            <span>Ingat sesi login administrator</span>
                        </label>
                        <span class="px-2 py-0.5 rounded bg-cahaya-100 text-cahaya-700 font-mono text-[11px] border border-cahaya-200">ID: ADM-001</span>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="grid grid-cols-2 gap-3 mt-6 pt-6 border-t border-cahaya-200">
                    <div class="p-3 rounded-xl bg-cream border border-cahaya-200">
                        <p class="text-[10px] font-bold text-cahaya-600">id_admin • nama_admin</p>
                        <p class="text-xs font-semibold text-cahaya-900 mt-0.5">ADM-001 • Budi Cahyono, S.Ak</p>
                    </div>
                    <div class="p-3 rounded-xl bg-cream border border-cahaya-200">
                        <p class="text-[10px] font-bold text-cahaya-600">Hak Akses Modul</p>
                        <p class="text-xs font-semibold text-cahaya-900 mt-0.5">Akuntansi & Arus Pendapatan</p>
                    </div>
                </div>
            </div>

            <div class="text-center text-[11px] text-cahaya-600 pt-4 border-t border-cahaya-100">
                <p>Akses Terautentikasi • Sistem Informasi Akuntansi Toko Cahaya Bangunan</p>
                <p class="mt-0.5">© {{ date('Y') }} Toko Cahaya Bangunan. Seluruh hak cipta dilindungi undang-undang.</p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>
