@extends('layout.app')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold mb-1.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cahaya-100 text-cahaya-800 border border-cahaya-200 uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-cahaya-500"></span>
                    Tahun Berjalan {{ $tahun }}
                </span>
                <span class="text-cahaya-600">• Buku Besar Pendapatan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">
                Selamat Datang Kembali, {{ auth()->user()->name ?? 'Budi Cahyono' }} ({{ auth()->user()->id_admin ?? 'ADM-001' }})
            </h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Ringkasan data transaksi pendapatan toko material bangunan hari ini secara real-time. Memantau arus kas masuk dan verifikasi faktur penjualan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 no-print">
            <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                <i data-lucide="filter" class="w-3.5 h-3.5 text-cahaya-500"></i>
                Tahun {{ $tahun }} (Aktif)
            </span>
            <a href="{{ route('dashboard.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800 transition">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                Perbarui Data
            </a>
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm transition">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                Cetak Ringkasan
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Total Pendapatan -->
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2 mb-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600">Total Pendapatan</p>
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-500 flex items-center justify-center">
                    <i data-lucide="banknote" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-cahaya-900 tracking-tight">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                <p class="text-xs font-semibold text-emerald-700 mt-1 flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                    +14.2% <span class="text-cahaya-600 font-normal">vs bulan lalu</span>
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-cahaya-100 flex items-center justify-between text-[11px]">
                <span class="text-cahaya-600">Penerimaan Kas & Piutang</span>
                <span class="font-bold text-emerald-700">100% Terbukukan</span>
            </div>
        </div>

        <!-- Jumlah Transaksi -->
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2 mb-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600">Jumlah Transaksi</p>
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-500 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-cahaya-900 tracking-tight">{{ number_format($jumlahTransaksi, 0, ',', '.') }} <span class="text-base font-semibold text-cahaya-700">Transaksi</span></p>
                <p class="text-xs text-cahaya-600 mt-1 flex items-center gap-1">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-cahaya-500"></i>
                    Faktur penjualan material tercatat
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-cahaya-100 flex items-center justify-between text-[11px]">
                <span class="text-cahaya-600">Frekuensi Penjualan</span>
                <span class="font-bold text-cahaya-800">Buku Kas Utama</span>
            </div>
        </div>

        <!-- Katalog Barang Aktif -->
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2 mb-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600">Katalog Barang Aktif</p>
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-500 flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-cahaya-900 tracking-tight">{{ number_format($totalSku, 0, ',', '.') }} <span class="text-base font-semibold text-cahaya-700">Item SKU</span></p>
                <p class="text-xs text-cahaya-600 mt-1">{{ $totalKategori }} Kategori Material Unggulan</p>
            </div>
            <div class="mt-4 pt-3 border-t border-cahaya-100 flex items-center justify-between text-[11px]">
                <span class="text-cahaya-600">Semen, Kayu, Besi, Cat, Pipa</span>
                <span class="font-bold text-emerald-700">Siap Jual</span>
            </div>
        </div>

        <!-- Mitra & Pelanggan -->
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2 mb-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600">Mitra & Pelanggan</p>
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-500 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-cahaya-900 tracking-tight">{{ number_format($totalPelanggan, 0, ',', '.') }} <span class="text-base font-semibold text-cahaya-700">Pelanggan</span></p>
                <p class="text-xs text-cahaya-600 mt-1 flex items-center gap-1">
                    <i data-lucide="star" class="w-3.5 h-3.5 text-amber-500"></i>
                    {{ $pelangganKontraktor }} Kontraktor & Pemborong
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-cahaya-100 flex items-center justify-between text-[11px]">
                <span class="text-cahaya-600">{{ $pelangganRetail }} Pelanggan Retail</span>
                <span class="font-bold text-cahaya-800">Terverifikasi</span>
            </div>
        </div>
    </div>

    <!-- Middle Section: Chart & Top Categories -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <!-- Tren Pendapatan Bulanan -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-lg font-bold text-cahaya-900">Tren Pendapatan Bulanan (Tahun {{ $tahun }})</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-cahaya-100 text-cahaya-700 text-[10px] font-bold border border-cahaya-200">Terverifikasi SIA</span>
                    </div>
                    <p class="text-xs text-cahaya-600 mt-0.5">Akumulasi pencatatan debit kas dan penerimaan faktur penjualan material bangunan</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5 font-semibold text-cahaya-800">
                        <span class="w-2.5 h-2.5 rounded-full bg-cahaya-800"></span>
                        Realisasi Pendapatan
                    </span>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="h-56 flex items-end justify-between gap-2 sm:gap-3 pt-6 pb-2 border-b border-cahaya-200">
                @foreach ($monthlyTrend as $m)
                    @php
                        $pct = $maxMonthly > 0 ? max(6, round(($m['total'] / $maxMonthly) * 100)) : 6;
                        $isPeak = $m['total'] > 0 && $m['total'] == $maxMonthly;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 group relative h-full justify-end">
                        <div class="opacity-0 group-hover:opacity-100 transition pointer-events-none absolute -top-7 px-2 py-1 rounded-lg bg-cahaya-900 text-white text-[10px] font-mono whitespace-nowrap z-10 shadow">
                            Rp {{ number_format($m['total'], 0, ',', '.') }}
                        </div>
                        <div class="w-full max-w-[36px] rounded-t-lg transition-all duration-300 {{ $isPeak ? 'bg-gradient-to-t from-cahaya-800 to-cahaya-400' : ($m['total'] > 0 ? 'bg-cahaya-800/85 hover:bg-cahaya-800' : 'bg-cahaya-100') }}"
                            style="height: {{ $m['total'] > 0 ? $pct : 8 }}%">
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between gap-2 sm:gap-3 pt-2">
                @foreach ($monthlyTrend as $m)
                    <div class="flex-1 text-center text-[11px] font-semibold {{ $m['total'] > 0 && $m['total'] == $maxMonthly ? 'text-cahaya-900 font-bold' : 'text-cahaya-600' }}">
                        {{ $m['label'] }}
                    </div>
                @endforeach
            </div>

            <div class="mt-5 p-3.5 rounded-xl bg-cream border border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <span class="flex items-center gap-2 text-cahaya-700">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-cahaya-500 shrink-0"></i>
                    Peningkatan penjualan didorong proyek konstruksi perumahan & renovasi.
                </span>
                <span class="font-bold text-cahaya-900 font-mono">Total: Rp {{ number_format(array_sum(array_column($monthlyTrend, 'total')), 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Kategori Terlaris -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-lg font-bold text-cahaya-900">Kategori Terlaris</h2>
                    <span class="text-[11px] font-bold text-cahaya-600 uppercase">{{ $tahun }}</span>
                </div>
                <p class="text-xs text-cahaya-600 mb-5">Kontribusi pendapatan per jenis kelompok material</p>

                <div class="space-y-4">
                    @forelse ($topCategories as $cat)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-cahaya-900">{{ $cat->nama_kategori }}</span>
                                <span class="font-bold text-cahaya-800 font-mono">Rp {{ number_format($cat->total, 0, ',', '.') }} ({{ $cat->persen }}%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-cahaya-100 overflow-hidden">
                                <div class="h-full rounded-full bg-cahaya-800" style="width: {{ $cat->persen }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-cahaya-600 italic">Belum ada data penjualan per kategori.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-6 p-3.5 rounded-xl bg-cream border border-cahaya-200 flex items-center justify-between text-xs">
                <span class="flex items-center gap-2 font-medium text-cahaya-700">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-cahaya-500"></i>
                    Rekapitulasi Omzet
                </span>
                <span class="font-bold text-cahaya-900">{{ $totalKategori }} Kategori Aktif</span>
            </div>
        </div>
    </div>

    <!-- Bottom: Daftar Transaksi Pendapatan Terbaru -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-bold text-cahaya-900">Daftar Transaksi Pendapatan Terbaru</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">Live Kasir</span>
                </div>
                <p class="text-xs text-cahaya-600 mt-0.5">Entri pencatatan faktur dan struk penjualan material kasir terintegrasi sistem akuntansi</p>
            </div>
            <div class="flex items-center gap-2 no-print">
                <a href="{{ route('transaksi.export.csv') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800 transition">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    Ekspor CSV
                </a>
                <a href="{{ route('transaksi.create') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    Input Transaksi
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Transaksi</th>
                        <th class="py-3.5 px-4">Tanggal & Waktu</th>
                        <th class="py-3.5 px-4">Pelanggan / Entitas</th>
                        <th class="py-3.5 px-4">Deskripsi Material</th>
                        <th class="py-3.5 px-4 text-right">Total Pendapatan</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($transaksiTerbaru as $trx)
                        <tr class="hover:bg-cream/60 transition">
                            <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-500 whitespace-nowrap">
                                <a href="{{ route('transaksi.show', $trx->id) }}" class="hover:underline">{{ $trx->id_transaksi }}</a>
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 whitespace-nowrap">
                                {{ $trx->tanggal_transaksi->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-cahaya-900 text-xs">{{ $trx->pelanggan->nama_pelanggan ?? '-' }}</p>
                                <p class="text-[11px] text-cahaya-600">{{ $trx->pelanggan->jenis_pelanggan ?? '' }}</p>
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 max-w-xs">
                                {{ $trx->details->map(fn($d) => $d->jumlah . ' ' . ($d->barang->satuan ?? '') . ' ' . ($d->barang->nama_barang ?? ''))->implode(', ') }}
                            </td>
                            <td class="py-4 px-4 text-right font-bold font-mono text-xs text-cahaya-900 whitespace-nowrap">
                                Rp {{ number_format($trx->total_pendapatan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-800 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="landmark" class="w-3.5 h-3.5 text-cahaya-500"></i>
                                    {{ $trx->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($trx->status_pembayaran === 'Lunas')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Lunas</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">{{ $trx->status_pembayaran }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center">
                                <a href="{{ route('transaksi.show', $trx->id) }}" title="Lihat Detail Faktur"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 transition">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-sm text-cahaya-600">Belum ada transaksi pendapatan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-cahaya-600">
            <span>Menampilkan {{ $transaksiTerbaru->count() }} dari {{ $jumlahTransaksi }} entri transaksi pendapatan tercatat</span>
            <a href="{{ route('transaksi.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white font-semibold transition">
                <span>Lihat Semua Transaksi Pendapatan</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
@endsection
