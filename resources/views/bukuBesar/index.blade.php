@extends('layout.app')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">Buku Kas Harian &gt; <span class="text-cahaya-900">Buku Besar Kas</span></p>
            <h1 class="text-2xl font-extrabold text-cahaya-900">Riwayat Transaksi Kronologis (Buku Besar Kas)</h1>
        </div>
        <a href="{{ route('bukubesar.export.excel') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
            <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Ekspor ke Excel / CSV
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm mb-6">
        <form action="{{ route('bukubesar.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label for="startDate" class="block text-xs font-bold text-cahaya-800 mb-1">Tanggal Mulai</label>
                <input type="date" id="startDate" name="start_date" value="{{ request('start_date') }}"
                    class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <div class="sm:col-span-4">
                <label for="endDate" class="block text-xs font-bold text-cahaya-800 mb-1">Tanggal Akhir</label>
                <input type="date" id="endDate" name="end_date" value="{{ request('end_date') }}"
                    class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <div class="sm:col-span-4 flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-cahaya-800 text-white text-xs font-semibold">Filter</button>
                @if (request('start_date') || request('end_date'))
                    <a href="{{ route('bukubesar.index') }}" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">Tanggal</th>
                        <th class="py-3.5 px-4">Referensi</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 px-4 text-right">Debit (Masuk)</th>
                        <th class="py-3.5 px-4 text-right">Kredit (Keluar)</th>
                        <th class="py-3.5 px-5 text-right">Saldo Berjalan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($bukuBesars as $item)
                        <tr class="hover:bg-cream/60">
                            <td class="py-3.5 px-5 text-xs text-cahaya-700">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td class="py-3.5 px-4 font-mono text-xs"><span class="px-2 py-0.5 rounded bg-cahaya-100 border border-cahaya-200">{{ $item->nomor_referensi }}</span></td>
                            <td class="py-3.5 px-4 text-xs text-cahaya-900">{{ $item->keterangan }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs font-semibold text-emerald-700">{{ $item->debit > 0 ? 'Rp ' . number_format($item->debit, 0, ',', '.') : '-' }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs font-semibold text-red-600">{{ $item->kredit > 0 ? 'Rp ' . number_format($item->kredit, 0, ',', '.') : '-' }}</td>
                            <td class="py-3.5 px-5 text-right font-mono font-bold text-xs text-cahaya-900">Rp {{ number_format($item->saldo, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-xs text-cahaya-600">Belum ada data buku besar kas.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-cahaya-100/80 border-t border-cahaya-200 font-bold text-xs text-cahaya-900">
                        <td colspan="3" class="py-3.5 px-5 text-right uppercase">Total Mutasi &amp; Saldo Akhir:</td>
                        <td class="py-3.5 px-4 text-right font-mono text-emerald-700">Rp {{ number_format($totalDebit ?? 0, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-mono text-red-600">Rp {{ number_format($totalKredit ?? 0, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-5 text-right font-mono text-cahaya-900">Rp {{ number_format($saldoAkhir ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
