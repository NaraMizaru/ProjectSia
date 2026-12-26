@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Pendapatan &gt; <span class="text-cahaya-900">Transaksi Pendapatan</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Daftar Transaksi Pendapatan</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Rekapitulasi faktur penjualan material bangunan, penerimaan kas tunai, transfer bank, dan piutang pelanggan.
            </p>
        </div>

        <div class="flex items-center gap-2.5 no-print">
            <a href="{{ route('transaksi.export.csv') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800 transition">
                <i data-lucide="download" class="w-4 h-4"></i>
                Ekspor CSV
            </a>
            <a href="{{ route('transaksi.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                Input Transaksi Pendapatan
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-cahaya-600">Total Pendapatan</p>
            <p class="text-xl font-extrabold text-cahaya-900 mt-1 font-mono">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-cahaya-600">Jumlah Faktur</p>
            <p class="text-xl font-extrabold text-cahaya-900 mt-1">{{ $totalTransaksi }} <span class="text-xs font-normal text-cahaya-600">Faktur</span></p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-emerald-700">Penerimaan Lunas</p>
            <p class="text-xl font-extrabold text-emerald-700 mt-1 font-mono">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-amber-700">Piutang / Tempo</p>
            <p class="text-xl font-extrabold text-amber-700 mt-1 font-mono">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm mb-5">
        <form action="{{ route('transaksi.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID transaksi, no faktur, atau nama pelanggan..."
                    class="w-full pl-10 pr-4 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900">
            </div>
            <select name="metode_pembayaran" onchange="this.form.submit()" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800">
                <option value="">Semua Metode Bayar</option>
                @foreach (['Tunai / Kas', 'Bank BCA', 'Bank Mandiri', 'Bank BRI', 'Piutang / 14H'] as $m)
                    <option value="{{ $m }}" {{ request('metode_pembayaran') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
            <select name="status_pembayaran" onchange="this.form.submit()" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800">
                <option value="">Semua Status</option>
                <option value="Lunas" {{ request('status_pembayaran') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="Piutang / Tempo" {{ request('status_pembayaran') === 'Piutang / Tempo' ? 'selected' : '' }}>Piutang / Tempo</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-cahaya-800 text-white text-xs font-semibold">Terapkan</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Transaksi / Faktur</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Rincian Item</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4 text-right">Total Pendapatan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($transaksis as $trx)
                        <tr class="hover:bg-cream/60 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <a href="{{ route('transaksi.show', $trx->id) }}" class="font-mono text-xs font-bold text-cahaya-500 hover:underline block">{{ $trx->id_transaksi }}</a>
                                <span class="text-[11px] font-mono text-cahaya-600">{{ $trx->no_faktur }}</span>
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 whitespace-nowrap">{{ $trx->tanggal_transaksi->format('d M Y, H:i') }} WIB</td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-cahaya-900 text-xs">{{ $trx->pelanggan->nama_pelanggan ?? '-' }}</p>
                                <p class="text-[11px] text-cahaya-600">{{ $trx->pelanggan->jenis_pelanggan ?? '' }}</p>
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 max-w-xs">
                                {{ $trx->details->count() }} Item: {{ $trx->details->take(2)->map(fn($d) => $d->barang->nama_barang ?? '')->implode(', ') }}
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-800 whitespace-nowrap">{{ $trx->metode_pembayaran }}</td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-xs text-cahaya-900 whitespace-nowrap">
                                Rp {{ number_format($trx->total_pendapatan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if ($trx->status_pembayaran === 'Lunas')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Lunas</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">{{ $trx->status_pembayaran }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('transaksi.show', $trx->id) }}" class="p-1.5 rounded-lg bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800" title="Detail Faktur">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini beserta jurnalnya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-sm text-cahaya-600">Belum ada transaksi pendapatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
            <span>Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi</span>
            <div>{{ $transaksis->links('pagination::tailwind') }}</div>
        </div>
    </div>
@endsection
