@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Akuntansi &amp; Pembukuan &gt; Jurnal Umum &gt; <span class="text-cahaya-900">{{ $jurnal->id_jurnal }}</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Detail Jurnal Umum (Ayat Jurnal Berpasangan)</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pemeriksaan dan pengelolaan baris akun double-entry debit dan kredit untuk bukti transaksi penjualan material Toko Cahaya Bangunan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 no-print">
            <span class="px-3 py-1.5 rounded-full {{ $jurnal->total_debit == $jurnal->total_kredit ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }} border text-xs font-bold">
                • {{ $jurnal->status_posting }} &amp; {{ $jurnal->total_debit == $jurnal->total_kredit ? 'Seimbang' : 'Belum Seimbang' }}
            </span>
            <a href="{{ route('jurnal.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Jurnal
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Voucher
            </button>
        </div>
    </div>

    <!-- Header Info -->
    <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm mb-6">
        <div class="flex items-center justify-between pb-4 border-b border-cahaya-100 mb-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-cahaya-600">Identitas Master Ledger</p>
                <h2 class="text-base font-bold text-cahaya-900">Informasi Induk Jurnal (Header)</h2>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-cahaya-100 font-mono text-xs font-semibold text-cahaya-800">PK: id_jurnal</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div class="p-4 rounded-xl bg-cream border border-cahaya-200">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">ID Jurnal</p>
                <p class="text-sm font-extrabold font-mono text-cahaya-900 mt-1">{{ $jurnal->id_jurnal }}</p>
                <p class="text-[11px] text-cahaya-600 mt-0.5">Tipe: Jurnal Pendapatan / Kas</p>
            </div>
            <div class="p-4 rounded-xl bg-cream border border-cahaya-200">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Tanggal &amp; Waktu Pembukuan</p>
                <p class="text-sm font-bold text-cahaya-900 mt-1">{{ $jurnal->tanggal_jurnal->format('d M Y, H:i') }} WIB</p>
                <p class="text-[11px] text-cahaya-600 mt-0.5">Periode Fiskal: {{ $jurnal->tanggal_jurnal->format('F Y') }}</p>
            </div>
            <div class="p-4 rounded-xl bg-cream border border-cahaya-200">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">No. Referensi Faktur</p>
                <p class="text-sm font-bold font-mono text-cahaya-500 mt-1">{{ $jurnal->no_referensi ?? '-' }}</p>
                @if ($jurnal->transaksi)
                    <a href="{{ route('transaksi.show', $jurnal->transaksi->id) }}" class="text-[11px] text-cahaya-700 hover:underline mt-0.5 inline-block">
                        Faktur: {{ $jurnal->transaksi->no_faktur }} →
                    </a>
                @endif
            </div>
            <div class="p-4 rounded-xl bg-cream border border-cahaya-200">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Petugas Akuntansi (Otorisator)</p>
                <p class="text-sm font-bold text-cahaya-900 mt-1">{{ $jurnal->user->name ?? 'Budi Cahyono, S.Ak' }}</p>
                <p class="text-[11px] text-cahaya-600 mt-0.5">ID: {{ $jurnal->user->id_admin ?? 'ADM-001' }}</p>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-cream border border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <div>
                <span class="font-bold text-cahaya-800 uppercase mr-2">Keterangan Transaksi:</span>
                <span class="text-cahaya-900">{{ $jurnal->keterangan }}</span>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white border border-cahaya-200 font-mono text-[11px] font-bold text-cahaya-800 shrink-0">SAK EMKM ✓</span>
        </div>
    </div>

    <!-- Daftar Rincian Akun -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-cahaya-900">Daftar Rincian Akun (Ayat Jurnal)</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-cahaya-100 text-cahaya-800 text-[11px] font-bold">{{ $jurnal->details->count() }} Baris Ayat</span>
                </div>
                <p class="text-xs text-cahaya-600 mt-0.5">Relasi Relasional: JURNAL (1 : N) DETAIL_JURNAL (N : 1) AKUN • Mode: Standar PSAK / SAK EMKM</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Detail</th>
                        <th class="py-3.5 px-4">Kode Akun</th>
                        <th class="py-3.5 px-4">Nama Akun &amp; Klasifikasi</th>
                        <th class="py-3.5 px-4 text-right">Debit (Rp)</th>
                        <th class="py-3.5 px-4 text-right">Kredit (Rp)</th>
                        <th class="py-3.5 px-5 text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @foreach ($jurnal->details as $idx => $d)
                        <tr class="hover:bg-cream/50">
                            <td class="py-4 px-5 font-mono text-xs text-cahaya-700">DTL-JRN-{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-cahaya-100 border border-cahaya-200 font-mono text-xs font-bold text-cahaya-900">{{ $d->akun->kode_akun ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-4 {{ $d->posisi_dr_cr === 'K' ? 'pl-8' : '' }}">
                                <p class="font-bold text-cahaya-900 text-sm">{{ $d->akun->nama_akun ?? '-' }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="px-2 py-0.5 rounded bg-cahaya-800 text-white text-[10px] font-bold uppercase">{{ $d->akun->kategori_akun ?? '' }}</span>
                                    <span class="text-xs text-cahaya-600">{{ $d->memo_baris }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-sm {{ $d->posisi_dr_cr === 'D' ? 'text-cahaya-900' : 'text-cahaya-600/50' }}">
                                {{ $d->posisi_dr_cr === 'D' ? 'Rp ' . number_format($d->nominal, 0, ',', '.') : 'Rp 0,00' }}
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-sm {{ $d->posisi_dr_cr === 'K' ? 'text-cahaya-900' : 'text-cahaya-600/50' }}">
                                {{ $d->posisi_dr_cr === 'K' ? 'Rp ' . number_format($d->nominal, 0, ',', '.') : 'Rp 0,00' }}
                            </td>
                            <td class="py-4 px-5 text-center no-print">
                                <form action="{{ route('jurnal.detail.destroy', [$jurnal->id, $d->id]) }}" method="POST" onsubmit="return confirm('Hapus baris ayat jurnal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus Baris">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-cahaya-100/80 border-t border-cahaya-200 font-bold text-cahaya-900 text-sm">
                        <td colspan="3" class="py-3.5 px-5 uppercase text-xs">Total Akumulasi Ayat Jurnal ({{ $jurnal->details->count() }} Baris)</td>
                        <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format($jurnal->total_debit, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format($jurnal->total_kredit, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-5 text-center no-print">✓</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @php $diff = abs($jurnal->total_debit - $jurnal->total_kredit); @endphp
        <div class="p-4 {{ $diff == 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }} border-t flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2.5">
                <i data-lucide="{{ $diff == 0 ? 'check-circle-2' : 'alert-triangle' }}" class="w-5 h-5"></i>
                <div>
                    <p class="font-bold">Status Validasi Keseimbangan Double-Entry:</p>
                    <p class="text-sm font-extrabold">
                        {{ $diff == 0 ? 'SEIMBANG (BALANCED) — Selisih Rp 0,00' : 'BELUM SEIMBANG — Selisih Rp ' . number_format($diff, 0, ',', '.') }}
                    </p>
                </div>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-white border border-current/20 font-bold text-[11px]">
                {{ $diff == 0 ? '✓ VALID UNTUK TUTUP BUKU PERIODE' : 'TAMBAHKAN BARIS PENYEIMBANG' }}
            </span>
        </div>
    </div>

    <!-- Formulir Tambah / Koreksi Ayat Jurnal -->
    <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm no-print">
        <div class="flex items-center justify-between pb-3 border-b border-cahaya-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-cahaya-900">Formulir Tambah / Koreksi Ayat Jurnal</h3>
                <p class="text-xs text-cahaya-600">Tambahkan akun penyesuaian pendapatan atau entri baris baru ke dalam jurnal ini</p>
            </div>
            <span class="text-[11px] font-mono font-bold text-cahaya-600">ENTITAS DETAIL_JURNAL</span>
        </div>

        <form action="{{ route('jurnal.detail.store', $jurnal->id) }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1.5">Pilih Akun (Chart of Accounts)</label>
                    <select name="akun_id" required class="w-full px-3.5 py-2.5 text-xs bg-cream border border-cahaya-200 rounded-xl">
                        @foreach ($akuns as $a)
                            <option value="{{ $a->id }}">{{ $a->kode_akun }} • {{ $a->nama_akun }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1.5">Posisi Akun</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="posisi_dr_cr" value="D" checked class="peer sr-only">
                            <div class="py-2.5 px-3 rounded-xl border border-cahaya-200 bg-cream text-cahaya-800 peer-checked:bg-cahaya-800 peer-checked:text-white text-xs font-bold text-center">DEBIT (DR)</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="posisi_dr_cr" value="K" class="peer sr-only">
                            <div class="py-2.5 px-3 rounded-xl border border-cahaya-200 bg-cream text-cahaya-800 peer-checked:bg-cahaya-800 peer-checked:text-white text-xs font-bold text-center">KREDIT (CR)</div>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1.5">Nominal Nilai (Rupiah)</label>
                    <input type="number" name="nominal" required min="1" placeholder="8940000"
                        class="w-full px-3.5 py-2.5 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono font-bold text-right">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 items-end">
                <div class="flex-1 w-full">
                    <label class="block text-[11px] font-bold uppercase text-cahaya-800 mb-1.5">Catatan Khusus / Memo Baris Ayat</label>
                    <input type="text" name="memo_baris" placeholder="Contoh: Penyesuaian penerimaan / diskon penjualan material..."
                        class="w-full px-3.5 py-2.5 text-xs bg-cream border border-cahaya-200 rounded-xl">
                </div>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-bold shadow-sm shrink-0">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Sisipkan ke Tabel
                </button>
            </div>
        </form>
    </div>
@endsection
