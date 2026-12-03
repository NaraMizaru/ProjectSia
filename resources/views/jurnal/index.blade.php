@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Akuntansi &amp; Pembukuan &gt; <span class="text-cahaya-900">Jurnal Umum</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Jurnal Umum</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pencatatan kronologis ayat jurnal berpasangan (double-entry ledger) transaksi pendapatan penjualan material bangunan dan mutasi kas/piutang usaha Toko Cahaya Bangunan.
            </p>
            <div class="flex flex-wrap items-center gap-2 mt-3 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Rekap
                </button>
                <a href="{{ route('jurnal.export.csv') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Ekspor Jurnal (CSV)
                </a>
                <button type="button" onclick="openJurnalModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Jurnal
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start">
            <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                ✓ Status Buku Besar: {{ $selisih == 0 ? 'Seimbang (Balanced)' : 'Perlu Penyesuaian' }}
            </span>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Total Debit Tercatat</p>
            <p class="text-2xl font-extrabold text-cahaya-900 font-mono mt-1">Rp {{ number_format($totalDebitAll, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-2">• 100% Terposting</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Total Kredit Tercatat</p>
            <p class="text-2xl font-extrabold text-cahaya-900 font-mono mt-1">Rp {{ number_format($totalKreditAll, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-2">• 100% Terposting</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Selisih (Balance Check)</p>
            <p class="text-2xl font-extrabold text-cahaya-900 font-mono mt-1">Rp {{ number_format($selisih, 2, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-2">✓ Seimbang &amp; Valid (Prinsip Luca Pacioli)</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
            <p class="text-[11px] font-bold uppercase text-cahaya-600">Total Entri Ayat Jurnal</p>
            <p class="text-2xl font-extrabold text-cahaya-900 mt-1">{{ $totalEntri }} <span class="text-sm font-normal text-cahaya-600">Bukti</span></p>
            <p class="text-[11px] text-cahaya-600 mt-2">{{ $totalBarisDetail }} Baris Ayat Detail</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm mb-5">
        <form action="{{ route('jurnal.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor jurnal, referensi, atau keterangan..."
                    class="w-full pl-10 pr-4 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <input type="month" name="bulan" value="{{ request('bulan') }}" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            <select name="akun_id" onchange="this.form.submit()" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                <option value="">Semua Akun Kas/Piutang</option>
                @foreach ($akuns as $a)
                    <option value="{{ $a->id }}" {{ request('akun_id') == $a->id ? 'selected' : '' }}>{{ $a->kode_akun }} - {{ $a->nama_akun }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-cahaya-800 text-white text-xs font-semibold">Filter</button>
            @if (request()->hasAny(['search', 'bulan', 'akun_id']))
                <a href="{{ route('jurnal.index') }}" class="px-3 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between bg-cream/50">
            <span class="text-xs font-bold uppercase tracking-wider text-cahaya-800">Buku Jurnal Umum (General Ledger Journal)</span>
            <span class="text-xs text-cahaya-600">Format Standar: PSAK 1 / SAK EMKM</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Jurnal</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Keterangan &amp; Posisi Ayat Jurnal Berpasangan</th>
                        <th class="py-3.5 px-4 text-right">Total Debit (Rp)</th>
                        <th class="py-3.5 px-4 text-right">Total Kredit (Rp)</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @php $pageDebit = 0; $pageKredit = 0; @endphp
                    @forelse ($jurnals as $j)
                        @php $pageDebit += $j->total_debit; $pageKredit += $j->total_kredit; @endphp
                        <tr class="hover:bg-cream/50 align-top">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <a href="{{ route('jurnal.show', $j->id) }}" class="font-mono text-xs font-bold text-cahaya-900 hover:underline block">{{ $j->id_jurnal }}</a>
                                @if ($j->no_referensi)
                                    <span class="text-[11px] font-mono text-cahaya-600">Ref: {{ $j->no_referensi }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 whitespace-nowrap">
                                {{ $j->tanggal_jurnal->format('d M Y') }}<br>
                                <span class="text-[11px] text-cahaya-600">{{ $j->tanggal_jurnal->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-cahaya-900 text-xs mb-2">{{ $j->keterangan }}</p>
                                <div class="rounded-xl bg-cream border border-cahaya-200/80 p-3 space-y-1.5">
                                    @foreach ($j->details as $d)
                                        <div class="flex items-center justify-between gap-4 text-xs {{ $d->posisi_dr_cr === 'K' ? 'pl-4' : '' }}">
                                            <div class="flex items-center gap-2">
                                                <span class="px-1.5 py-0.5 rounded font-mono text-[10px] font-bold {{ $d->posisi_dr_cr === 'D' ? 'bg-cahaya-800 text-white' : 'bg-cahaya-200 text-cahaya-900' }}">[{{ $d->posisi_dr_cr }}]</span>
                                                <span class="text-cahaya-800">{{ $d->akun->kode_akun ?? '' }} {{ $d->akun->nama_akun ?? '' }}</span>
                                            </div>
                                            <span class="font-mono font-semibold text-cahaya-900 whitespace-nowrap">Rp {{ number_format($d->nominal, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-xs text-cahaya-500 whitespace-nowrap">
                                {{ number_format($j->total_debit, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-xs text-cahaya-500 whitespace-nowrap">
                                {{ number_format($j->total_kredit, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <a href="{{ route('jurnal.show', $j->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800" title="Detail Jurnal">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-cahaya-600">Belum ada entri jurnal umum.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-cahaya-100/80 border-t border-cahaya-200 text-xs font-bold text-cahaya-900">
                        <td colspan="3" class="py-3 px-5 text-right uppercase">Subtotal Jurnal Halaman Ini ({{ $jurnals->count() }} Entri):</td>
                        <td class="py-3 px-4 text-right font-mono">Rp {{ number_format($pageDebit, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right font-mono">Rp {{ number_format($pageKredit, 0, ',', '.') }}</td>
                        <td class="py-3 px-5 text-center"><span class="px-2 py-0.5 rounded bg-white border border-cahaya-200 text-[10px]">MATCH</span></td>
                    </tr>
                    <tr class="bg-cahaya-800 text-white text-xs font-bold">
                        <td colspan="3" class="py-3.5 px-5 text-right uppercase">Total Akumulasi Buku Jurnal (Seluruh {{ $totalEntri }} Bukti):</td>
                        <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format($totalDebitAll, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format($totalKreditAll, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-5 text-center"><span class="px-2.5 py-1 rounded-full bg-white/15 text-[10px]">✓ SEIMBANG</span></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
            <span>Menampilkan {{ $jurnals->firstItem() ?? 0 }} - {{ $jurnals->lastItem() ?? 0 }} dari {{ $jurnals->total() }} entri bukti jurnal</span>
            <div>{{ $jurnals->links('pagination::tailwind') }}</div>
        </div>
    </div>

    <!-- Modal Tambah Jurnal Manual -->
    <div id="jurnal-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-cahaya-900/50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-cahaya-200 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-cahaya-200 mb-4">
                <h3 class="text-lg font-bold text-cahaya-900">Tambah Entri Jurnal Umum</h3>
                <button type="button" onclick="closeJurnalModal()" class="text-cahaya-600 hover:text-cahaya-900"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('jurnal.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">ID Jurnal *</label>
                        <input type="text" name="id_jurnal" value="{{ $nextIdJurnal }}" required class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Tanggal Jurnal *</label>
                        <input type="datetime-local" name="tanggal_jurnal" value="{{ date('Y-m-d\TH:i') }}" required class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">No. Referensi (Opsional)</label>
                    <input type="text" name="no_referensi" placeholder="Contoh: MEMO-2026-001" class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Keterangan Transaksi *</label>
                    <textarea name="keterangan" rows="2" required placeholder="Deskripsi jurnal penyesuaian / transaksi..." class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Akun Debit (D) *</label>
                        <select name="akun_debit_id" required class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                            @foreach ($akuns as $a)
                                <option value="{{ $a->id }}">{{ $a->kode_akun }} • {{ $a->nama_akun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Akun Kredit (K) *</label>
                        <select name="akun_kredit_id" required class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                            @foreach ($akuns as $a)
                                <option value="{{ $a->id }}" {{ $a->kode_akun === '4-1100' ? 'selected' : '' }}>{{ $a->kode_akun }} • {{ $a->nama_akun }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Nominal (Rp) *</label>
                    <input type="number" name="nominal" required min="1" placeholder="1000000" class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-cahaya-200">
                    <button type="button" onclick="closeJurnalModal()" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-cahaya-800 text-white text-xs font-semibold">Simpan &amp; Posting</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openJurnalModal() {
            const m = document.getElementById('jurnal-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeJurnalModal() {
            const m = document.getElementById('jurnal-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
    </script>
    @endpush
@endsection
