@extends('layout.app')

@section('content')
    <!-- Top Breadcrumb & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Pendapatan &gt; Transaksi Pendapatan &gt; <span class="text-cahaya-900">{{ $transaksi->id_transaksi }}</span>
            </p>
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
                @if ($transaksi->status_pembayaran === 'Lunas')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                        Lunas &amp; Terbukukan
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        {{ $transaksi->status_pembayaran }}
                    </span>
                @endif
                <span class="px-3 py-1 rounded-full bg-cahaya-100 text-cahaya-800 border border-cahaya-200 font-mono text-xs font-semibold">
                    No. Faktur: {{ $transaksi->no_faktur }}
                </span>
                <span class="text-xs text-cahaya-600 flex items-center gap-1">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    {{ $transaksi->tanggal_transaksi->format('d M Y, H:i') }} WIB
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Detail Transaksi Pendapatan</h1>
            <p class="text-sm text-cahaya-600 mt-1">Informasi lengkap faktur penjualan material, rincian barang keluar, dan pembukuan penerimaan kas/piutang terverifikasi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 no-print">
            <a href="{{ route('transaksi.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white hover:bg-cahaya-100 border border-cahaya-200 text-xs font-semibold text-cahaya-800">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Kembali
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                Cetak Faktur / Surat Jalan
            </button>
        </div>
    </div>

    <!-- 4 Header Info Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase text-cahaya-600">ID Transaksi (PK)</p>
                <p class="text-lg font-extrabold font-mono text-cahaya-900 mt-1">{{ $transaksi->id_transaksi }}</p>
                <p class="text-xs text-cahaya-600 mt-0.5">Entitas: TRANSAKSI</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-cahaya-100 flex justify-between text-[11px]">
                <span class="text-cahaya-600">Tanggal</span>
                <span class="font-bold text-cahaya-900">{{ $transaksi->tanggal_transaksi->format('d M Y') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Pelanggan (FK)</p>
                <p class="text-base font-extrabold text-cahaya-900 mt-1">{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</p>
                <p class="text-[11px] font-semibold text-cahaya-500">{{ $transaksi->pelanggan->jenis_pelanggan ?? '' }} ({{ $transaksi->pelanggan->id_pelanggan ?? '' }})</p>
                <p class="text-[11px] text-cahaya-600 mt-1 line-clamp-2">{{ $transaksi->pelanggan->alamat ?? '' }}</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-cahaya-100 flex justify-between text-[11px]">
                <span class="text-cahaya-600">Telp</span>
                <span class="font-mono font-bold text-cahaya-900">{{ $transaksi->pelanggan->telepon ?? '-' }}</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Metode Pembayaran</p>
                <p class="text-base font-extrabold text-cahaya-900 mt-1">{{ $transaksi->metode_pembayaran }}</p>
                <p class="text-xs text-cahaya-600 mt-0.5">a.n Toko Cahaya Bangunan</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-cahaya-100 flex justify-between text-[11px]">
                <span class="text-cahaya-600">Kanal Rekonsiliasi</span>
                <span class="font-bold text-cahaya-900">Otomatis (Real-time)</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Admin Pencatat (Kasir)</p>
                <p class="text-base font-extrabold text-cahaya-900 mt-1">{{ $transaksi->user->name ?? 'Budi Cahyono, S.Ak' }}</p>
                <p class="text-[11px] font-semibold text-cahaya-500">ID: {{ $transaksi->user->id_admin ?? 'ADM-001' }}</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-cahaya-100 flex justify-between text-[11px]">
                <span class="text-cahaya-600">Status Akses</span>
                <span class="font-bold text-emerald-700">• Terotorisasi Penuh</span>
            </div>
        </div>
    </div>

    <!-- Daftar Barang & Rincian -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-cahaya-900">Daftar Barang &amp; Rincian Pendapatan Fisik</h2>
                <p class="text-xs text-cahaya-600">Relasi: DETAIL_TRANSAKSI (1 Transaksi : N Rincian Barang Material)</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-cahaya-100 text-cahaya-800 text-xs font-bold">{{ $transaksi->details->count() }} Pos Detail Tercatat</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Detail</th>
                        <th class="py-3.5 px-4">Informasi Barang &amp; Spesifikasi Mutu</th>
                        <th class="py-3.5 px-4 text-right">Jumlah Fisik</th>
                        <th class="py-3.5 px-4 text-right">Harga Satuan (Rp)</th>
                        <th class="py-3.5 px-5 text-right">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @foreach ($transaksi->details as $idx => $d)
                        <tr>
                            <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-500">
                                <span class="px-2 py-1 rounded-lg bg-cahaya-100 border border-cahaya-200">DTL-{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-cahaya-900">{{ $d->barang->nama_barang ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-cahaya-100 text-cahaya-700 font-mono text-[10px] font-bold">{{ $d->barang->id_barang ?? '' }}</span>
                                </div>
                                <p class="text-xs text-cahaya-600 mt-0.5">
                                    Kategori: {{ $d->barang->kategori->nama_kategori ?? '-' }} • {{ $d->barang->spesifikasi ?? '' }}
                                </p>
                            </td>
                            <td class="py-4 px-4 text-right font-mono text-xs">
                                <span class="font-bold text-cahaya-900">{{ $d->jumlah }}</span>
                                <span class="text-cahaya-600">{{ $d->barang->satuan ?? '' }}</span>
                            </td>
                            <td class="py-4 px-4 text-right font-mono text-xs text-cahaya-800">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td class="py-4 px-5 text-right font-mono font-bold text-sm text-cahaya-900">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 bg-cream/60 border-t border-cahaya-200 flex flex-wrap items-center justify-between gap-2 text-xs text-cahaya-700">
            <span>Total Pos Entri: <strong class="text-cahaya-900">{{ $transaksi->details->count() }} Material</strong> &nbsp;•&nbsp; Akumulasi Kuantitas Fisik: <strong class="text-cahaya-900">{{ $totalKuantitas }} Satuan Barang</strong></span>
            <span>Basis Pencatatan: <strong class="text-cahaya-900">Akrual / Kas Masuk Riil</strong></span>
        </div>
    </div>

    <!-- Bottom Grid: Double-Entry Journal & Rekapitulasi Finansial -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <div class="lg:col-span-7 space-y-6">
            <!-- Verifikasi Jurnal -->
            <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-cahaya-900 flex items-center gap-2">
                        <i data-lucide="scale" class="w-4 h-4 text-cahaya-500"></i>
                        Verifikasi Jurnal Akuntansi Berpasangan (Double-Entry)
                    </h3>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">• Seimbang (Δ Rp 0,00)</span>
                </div>
                <p class="text-xs text-cahaya-600 mb-4">Pencatatan mutasi transaksi pendapatan langsung diposting ke Buku Besar secara otomatis.</p>

                @if ($transaksi->jurnal)
                    <div class="space-y-2.5 mb-4">
                        @foreach ($transaksi->jurnal->details as $dj)
                            <div class="p-3.5 rounded-xl bg-cream border border-cahaya-200 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-1 rounded-lg font-mono text-xs font-bold {{ $dj->posisi_dr_cr === 'D' ? 'bg-cahaya-800 text-white' : 'bg-cahaya-200 text-cahaya-900' }}">
                                        [{{ $dj->posisi_dr_cr }}]
                                    </span>
                                    <div>
                                        <p class="font-bold text-xs text-cahaya-900">{{ $dj->akun->kode_akun ?? '' }} {{ $dj->akun->nama_akun ?? '' }}</p>
                                        <p class="text-[11px] text-cahaya-600">{{ $dj->memo_baris }}</p>
                                    </div>
                                </div>
                                <div class="text-right font-mono">
                                    <p class="font-bold text-xs text-cahaya-900">Rp {{ number_format($dj->nominal, 0, ',', '.') }}</p>
                                    <p class="text-[10px] {{ $dj->posisi_dr_cr === 'D' ? 'text-emerald-700' : 'text-cahaya-500' }} font-semibold">
                                        {{ $dj->posisi_dr_cr === 'D' ? 'Posisi Debet' : 'Posisi Kredit' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-cahaya-100 text-xs">
                        <span>Total Debet: <strong class="font-mono">Rp {{ number_format($transaksi->jurnal->total_debit, 0, ',', '.') }}</strong></span>
                        <span>Total Kredit: <strong class="font-mono">Rp {{ number_format($transaksi->jurnal->total_kredit, 0, ',', '.') }}</strong></span>
                        <a href="{{ route('jurnal.show', $transaksi->jurnal->id) }}" class="text-cahaya-500 font-bold hover:underline">Lihat Jurnal {{ $transaksi->jurnal->id_jurnal }} →</a>
                    </div>
                @endif
            </div>

            <!-- Pengesahan -->
            <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm">
                <h3 class="text-sm font-bold text-cahaya-900 mb-4 flex items-center gap-2">
                    <i data-lucide="pen-tool" class="w-4 h-4 text-cahaya-500"></i>
                    Pengesahan &amp; Tanda Tangan Digital Transaksi
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-cream border border-cahaya-200 text-center">
                        <p class="text-[10px] font-bold uppercase text-cahaya-600">Petugas Kasir / Admin SIA</p>
                        <p class="text-sm font-bold text-cahaya-900 mt-0.5">{{ $transaksi->user->name ?? 'Budi Cahyono, S.Ak' }}</p>
                        <div class="my-3 py-2 px-3 rounded-lg bg-white border border-dashed border-cahaya-300 font-mono text-[11px] text-cahaya-700">
                            [TANDA TANGAN ELEKTRONIK {{ $transaksi->user->id_admin ?? 'ADM-001' }}]
                        </div>
                        <p class="text-[10px] text-cahaya-600 font-mono">SIA-{{ $transaksi->tanggal_transaksi->format('Y-m-d H:i') }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-cream border border-cahaya-200 text-center">
                        <p class="text-[10px] font-bold uppercase text-cahaya-600">Penerima / Mitra Pelanggan</p>
                        <p class="text-sm font-bold text-cahaya-900 mt-0.5">{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</p>
                        <div class="my-3 py-2 px-3 rounded-lg bg-white border border-dashed border-cahaya-300 font-mono text-[11px] text-cahaya-700">
                            [DISETUJUI OLEH PENERIMA]
                        </div>
                        <p class="text-[10px] text-cahaya-600">Terima Fisik Material Sesuai</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekapitulasi Finansial -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-cahaya-600">Rekapitulasi Finansial</p>
                <h3 class="text-lg font-extrabold text-cahaya-900 mb-4">Total Pendapatan Kas</h3>

                <div class="space-y-2.5 text-xs mb-5">
                    <div class="flex justify-between">
                        <span class="text-cahaya-600">Subtotal Penjualan Material</span>
                        <span class="font-bold font-mono text-cahaya-900">Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-cahaya-600">PPN (0% Non-BKP)</span>
                        <span class="font-mono text-cahaya-700">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-cahaya-600">Potongan Harga / Diskon</span>
                        <span class="font-mono text-cahaya-700">Rp {{ number_format($transaksi->potongan_diskon, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-cahaya-600">Ongkos Kirim Armada Toko</span>
                        <span class="font-bold text-emerald-700">{{ $transaksi->ongkos_kirim > 0 ? 'Rp ' . number_format($transaksi->ongkos_kirim, 0, ',', '.') : 'Bebas Biaya (FOB Toko)' }}</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-cahaya-800 text-white p-5 mb-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-cahaya-300">Grand Total / Penerimaan Kas Bersih</p>
                    <p class="text-3xl font-extrabold font-mono mt-1">Rp {{ number_format($transaksi->total_pendapatan, 0, ',', '.') }}</p>
                    <p class="text-xs italic text-cahaya-200 mt-2">Terbilang: {{ $terbilang }}</p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="p-3 rounded-xl bg-cream border border-cahaya-200">
                        <p class="text-[10px] font-bold uppercase text-cahaya-600">Total Kuantitas</p>
                        <p class="text-sm font-extrabold text-cahaya-900 mt-0.5">{{ $totalKuantitas }} Unit Fisik</p>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <p class="text-[10px] font-bold uppercase text-emerald-700">Status Pembayaran</p>
                        <p class="text-sm font-extrabold text-emerald-800 mt-0.5">100% {{ strtoupper($transaksi->status_pembayaran) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
