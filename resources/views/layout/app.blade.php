<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Sistem Akuntansi' }} | Toko Cahaya Bangunan</title>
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
                        sidebar: '#FAF1E8',
                        surface: '#FBF5EE',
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
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            main { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
</head>

<body class="bg-cream text-cahaya-900 font-sans antialiased min-h-screen flex">
    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-cahaya-900/40 z-30 hidden lg:hidden no-print"></div>

    <!-- Sidebar -->
    @include('layout.sidebar')

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        <!-- Top Header Bar -->
        <header class="sticky top-0 z-20 bg-cream/90 backdrop-blur border-b border-cahaya-200 px-4 sm:px-8 py-3.5 no-print">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl border border-cahaya-200 bg-white text-cahaya-800 hover:bg-cahaya-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <form action="{{ route('transaksi.index') }}" method="GET" class="relative w-full hidden sm:block">
                        <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Pencarian cepat faktur, pelanggan, akun..."
                            class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-cahaya-200 rounded-xl text-cahaya-900 placeholder-cahaya-600/70 focus:outline-none focus:ring-2 focus:ring-cahaya-500/30 focus:border-cahaya-500">
                    </form>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden md:flex items-center gap-2 px-3.5 py-2 rounded-xl bg-cahaya-100 border border-cahaya-200 text-xs font-medium text-cahaya-800">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-cahaya-500"></i>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <a href="{{ route('transaksi.create') }}" title="Input Transaksi Cepat"
                        class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-cahaya-200 text-cahaya-700 hover:bg-cahaya-100 transition">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                    </a>

                    <div class="flex items-center gap-2.5 pl-2 border-l border-cahaya-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-cahaya-900 leading-tight">{{ auth()->user()->name ?? 'Budi Cahyono, S.Ak' }}</p>
                            <p class="text-[11px] font-mono text-cahaya-600">{{ auth()->user()->id_admin ?? 'ADM-001' }} (Aktif)</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-cahaya-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 px-4 sm:px-8 py-6 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm no-print">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm no-print">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm no-print">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                        Terdapat kesalahan input:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>

</html>
