<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-sidebar border-r border-cahaya-200 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0 no-print">
    <div class="p-5 overflow-y-auto">
        <!-- Brand -->
        <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3 mb-7 px-1">
            <div class="w-10 h-10 rounded-xl bg-cahaya-800 text-white flex items-center justify-center shadow-sm shrink-0">
                <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-sm font-extrabold text-cahaya-900 leading-tight">Cahaya<br>Bangunan</h1>
                <p class="text-[10px] font-semibold tracking-wider text-cahaya-600 uppercase mt-0.5">Sistem Akuntansi</p>
            </div>
        </a>

        <!-- Menu Navigasi -->
        <p class="px-3 mb-2 text-[10px] font-bold tracking-widest text-cahaya-600 uppercase">Menu Navigasi</p>
        <nav class="space-y-1">
            @php
                $navItems = [
                    ['route' => 'dashboard.index', 'match' => 'dashboard.*', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'barang.index', 'match' => 'barang.*', 'icon' => 'package', 'label' => 'Data Barang & Kategori'],
                    ['route' => 'pelanggan.index', 'match' => 'pelanggan.*', 'icon' => 'users', 'label' => 'Data Pelanggan'],
                    ['route' => 'transaksi.index', 'match' => 'transaksi.*', 'icon' => 'receipt', 'label' => 'Transaksi Pendapatan'],
                    ['route' => 'jurnal.index', 'match' => 'jurnal.*', 'icon' => 'book-open', 'label' => 'Jurnal Umum'],
                    ['route' => 'akun.index', 'match' => 'akun.*', 'icon' => 'git-fork', 'label' => 'Daftar Akun'],
                    ['route' => 'laporan.index', 'match' => 'laporan.*', 'icon' => 'file-bar-chart', 'label' => 'Laporan Pendapatan'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $active ? 'bg-cahaya-800 text-white shadow-sm' : 'text-cahaya-700 hover:bg-cahaya-100 hover:text-cahaya-900' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $active ? 'text-white' : 'text-cahaya-600' }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Kas Legacy Submenu -->
        <p class="px-3 mt-6 mb-2 text-[10px] font-bold tracking-widest text-cahaya-600 uppercase">Buku Kas Harian</p>
        <nav class="space-y-1">
            <a href="{{ route('kasmasuk.index') }}"
                class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('kasmasuk.*') ? 'bg-cahaya-800 text-white' : 'text-cahaya-700 hover:bg-cahaya-100' }}">
                <i data-lucide="arrow-down-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>Kas Masuk</span>
            </a>
            <a href="{{ route('kaskeluar.index') }}"
                class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('kaskeluar.*') ? 'bg-cahaya-800 text-white' : 'text-cahaya-700 hover:bg-cahaya-100' }}">
                <i data-lucide="arrow-up-circle" class="w-4 h-4 text-red-500 shrink-0"></i>
                <span>Kas Keluar</span>
            </a>
            <a href="{{ route('bukubesar.index') }}"
                class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('bukubesar.*') ? 'bg-cahaya-800 text-white' : 'text-cahaya-700 hover:bg-cahaya-100' }}">
                <i data-lucide="notebook-text" class="w-4 h-4 text-cahaya-600 shrink-0"></i>
                <span>Buku Besar Kas</span>
            </a>
        </nav>
    </div>

    <!-- Footer Version & Logout -->
    <div class="p-4 border-t border-cahaya-200 space-y-2.5">
        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-cahaya-100/80 border border-cahaya-200">
            <div>
                <p class="text-[10px] font-bold tracking-wider text-cahaya-600 uppercase">Versi Desktop</p>
                <p class="text-xs font-mono font-semibold text-cahaya-800">v2.4.0 SIA-CB</p>
            </div>
            <i data-lucide="badge-check" class="w-4 h-4 text-cahaya-500"></i>
        </div>
        <a href="{{ route('auth.logout') }}"
            class="flex items-center justify-center gap-2 w-full px-3.5 py-2 rounded-xl text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200/70 transition">
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
            <span>Keluar Sesi</span>
        </a>
    </div>
</aside>
