@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Laporan Keuangan &gt; <span class="text-cahaya-900">Laporan Pendapatan Penjualan Material</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Laporan Pendapatan Penjualan Material</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Rekapitulasi pendapatan kotor penjualan material bangunan berdasarkan agregasi entitas <span class="font-bold">TRANSAKSI</span> dan <span class="font-bold">DETAIL_TRANSAKSI</span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 no-print">
            <a href="{{ route('laporan.export.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> Ekspor Excel / CSV
            </a>
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Parameter Periode Laporan -->
    <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm mb-6 no-print">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-4 border-b border-cahaya-100 mb-4">
            <div>
                <h3 class="text-sm font-bold text-cahaya-900">Filter Parameter Periode Laporan</h3>
                <p class="text-xs text-cahaya-600">Tentukan rentang tanggal pembukuan transaksi arus kas dan piutang penjualan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="font-bold text-cahaya-600 uppercase mr-1">Preset:</span>
                @foreach (['bulan_ini' => 'Bulan Ini', 'bulan_lalu' => 'Bulan Lalu', 'kuartal_iv' => 'Kuartal IV', 'tahun_berjalan' => 'Tahun Berjalan'] as $key => $label)
                    <a href="{{ route('laporan.index', ['preset' => $key]) }}"
                        class="px-3 py-1.5 rounded-xl font-semibold transition {{ $preset === $key ? 'bg-cahaya-800 text-white' : 'bg-cahaya-100 text-cahaya-800 hover:bg-cahaya-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1">Tanggal Awal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <div class="sm:col-span-4 flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.index') }}" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Reset Filter</a>
            </div>
        </form>
    </div>

    <!-- 3 KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Total Pendapatan Bruto</p>
            <p class="text-3xl font-extrabold text-cahaya-900 font-mono mt-1">Rp {{ number_format($totalPendapatanBruto, 0, ',', '.') }}</p>
            <p class="text-xs text-cahaya-600 mt-2">Akumulasi bruto penjualan material periode terpilih</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Jumlah Transaksi</p>
            <p class="text-3xl font-extrabold text-cahaya-900 mt-1">{{ $jumlahTransaksi }} <span class="text-base font-semibold text-cahaya-600">Faktur</span></p>
            <p class="text-xs text-cahaya-600 mt-2">Rata-rata omset <strong class="font-mono text-cahaya-900">Rp {{ number_format($rataRataOmset, 0, ',', '.') }}</strong> per transaksi</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Total Kuantitas Fisik</p>
            <p class="text-3xl font-extrabold text-cahaya-900 mt-1">{{ number_format($totalKuantitasFisik, 0, ',', '.') }} <span class="text-base font-semibold text-cahaya-600">Satuan Fisik</span></p>
            <p class="text-xs text-cahaya-600 mt-2">Agregasi Sak semen, Batang baja, &amp; M³ bata/pasir</p>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base font-bold text-cahaya-900">Tren Pertumbuhan Pendapatan Bulanan (Tahun Buku {{ $tahun }})</h2>
                <p class="text-xs text-cahaya-600">Visualisasi perolehan omset penjualan material bangunan per bulan (Januari - Desember {{ $tahun }})</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-cahaya-100 border border-cahaya-200 font-mono text-xs font-bold text-cahaya-900">
                YTD: Rp {{ number_format($ytdTotal, 0, ',', '.') }}
            </span>
        </div>

        <div class="h-48 flex items-end justify-between gap-2 sm:gap-3 pt-6 pb-2 border-b border-cahaya-200">
            @foreach ($monthlyTrend as $m)
                @php $pct = $maxMonthly > 0 ? max(6, round(($m['total'] / $maxMonthly) * 100)) : 6; @endphp
                <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                    <div class="opacity-0 group-hover:opacity-100 transition pointer-events-none absolute -top-7 px-2 py-1 rounded-lg bg-cahaya-900 text-white text-[10px] font-mono whitespace-nowrap z-10">
                        Rp {{ number_format($m['total'], 0, ',', '.') }}
                    </div>
                    <div class="w-full max-w-[40px] rounded-t-lg {{ $m['total'] > 0 ? 'bg-gradient-to-t from-cahaya-800 to-cahaya-400' : 'bg-cahaya-100' }}"
                        style="height: {{ $m['total'] > 0 ? $pct : 8 }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between gap-2 sm:gap-3 pt-2">
            @foreach ($monthlyTrend as $m)
                <div class="flex-1 text-center text-[11px] font-semibold text-cahaya-600">{{ $m['label'] }}</div>
            @endforeach
        </div>
    </div>

    <!-- Rekapitulasi Faktur Table -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-cahaya-900">Rekapitulasi Faktur Pendapatan (Entitas TRANSAKSI &amp; DETAIL_TRANSAKSI)</h3>
                <p class="text-xs text-cahaya-600">Menampilkan {{ $transaksis->count() }} dari {{ $transaksis->total() }} transaksi tercatat pada rentang filter aktif.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-cahaya-100 text-cahaya-800 text-[11px] font-bold">Status: Pendapatan Terverifikasi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">No.</th>
                        <th class="py-3.5 px-4">Tanggal Transaksi</th>
                        <th class="py-3.5 px-4">ID Transaksi</th>
                        <th class="py-3.5 px-4">Nama Pelanggan</th>
                        <th class="py-3.5 px-4">Komposisi Item Terlaris</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-5 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($transaksis as $i => $t)
                        <tr class="hover:bg-cream/60">
                            <td class="py-3.5 px-5 text-xs text-cahaya-600">{{ $transaksis->firstItem() + $i }}</td>
                            <td class="py-3.5 px-4 text-xs text-cahaya-800 whitespace-nowrap">{{ $t->tanggal_transaksi->format('d M Y') }}</td>
                            <td class="py-3.5 px-4 font-mono text-xs font-bold text-cahaya-500 whitespace-nowrap">
                                <a href="{{ route('transaksi.show', $t->id) }}" class="hover:underline">{{ $t->id_transaksi }}</a>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-xs text-cahaya-900">{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-xs text-cahaya-700">
                                <span class="px-2.5 py-1 rounded-lg bg-cream border border-cahaya-200 inline-block">
                                    {{ $t->details->count() }} Item / {{ $t->details->take(2)->map(fn($d) => $d->barang->nama_barang ?? '')->implode(', ') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $t->status_pembayaran === 'Lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $t->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right font-mono font-bold text-xs text-cahaya-900 whitespace-nowrap">
                                Rp {{ number_format($t->total_pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-cahaya-600">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-cahaya-100/80 border-t border-cahaya-200">
                        <td colspan="6" class="py-4 px-5 text-xs font-bold uppercase text-cahaya-800">
                            Total Pendapatan Periode Ini ({{ $jumlahTransaksi }} Transaksi Tervalidasi)
                        </td>
                        <td class="py-4 px-5 text-right">
                            <span class="inline-block px-4 py-2 rounded-xl bg-cahaya-800 text-white font-mono font-extrabold text-sm">
                                Rp {{ number_format($totalPendapatanBruto, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
            <span>Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi aktif</span>
            <div>{{ $transaksis->links('pagination::tailwind') }}</div>
        </div>
    </div>
@endsection
