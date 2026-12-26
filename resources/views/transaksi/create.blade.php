@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Pendapatan &gt; <span class="text-cahaya-900">Input Transaksi Pendapatan</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Input Transaksi Pendapatan</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pencatatan faktur transaksi penjualan bahan bangunan dan penerimaan kas/transfer sesuai relasi entitas ERD <span class="font-bold">TRANSAKSI</span> &amp; <span class="font-bold">DETAIL_TRANSAKSI</span>.
            </p>
        </div>
        <div class="flex flex-col items-end gap-1.5 text-xs">
            <span class="px-3 py-1 rounded-full bg-cahaya-100 border border-cahaya-200 font-semibold text-cahaya-800">• Mode: Entri Transaksi Baru</span>
            <span class="px-3 py-1 rounded-full bg-white border border-cahaya-200 font-mono text-cahaya-700">Faktur: {{ $nextIdTransaksi }}</span>
        </div>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST" id="transaksi-form">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left 8 Cols: Faktur Induk & Detail Barang -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Faktur Induk Penjualan -->
                <div class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-cahaya-100 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-800 flex items-center justify-center">
                                <i data-lucide="file-check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-cahaya-900">Faktur Induk Penjualan</h2>
                                <p class="text-xs text-cahaya-600">Entitas Master: TRANSAKSI (PK: id_transaksi)</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-cahaya-100 text-cahaya-800 font-mono text-[11px] font-bold">SIA-MOD-REV-01</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">ID Transaksi *</label>
                            <input type="text" name="id_transaksi" value="{{ old('id_transaksi', $nextIdTransaksi) }}" required
                                class="w-full px-3.5 py-2.5 text-sm bg-cream border border-cahaya-200 rounded-xl font-mono font-bold text-cahaya-900">
                            <p class="text-[11px] text-cahaya-600 mt-1">Auto PK: id_transaksi (CHAR/VARCHAR otomatis)</p>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">Tanggal Transaksi *</label>
                            <input type="datetime-local" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', date('Y-m-d\TH:i')) }}" required
                                class="w-full px-3.5 py-2.5 text-sm bg-cream border border-cahaya-200 rounded-xl text-cahaya-900">
                            <p class="text-[11px] text-cahaya-600 mt-1">Format Buku Besar: {{ date('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-[11px] font-bold uppercase tracking-wider text-cahaya-800">Pilih Pelanggan (FK: ID_PELANGGAN) *</label>
                            <a href="{{ route('pelanggan.index') }}" class="text-[11px] font-bold text-cahaya-500 hover:underline">+ Entri Pelanggan Baru</a>
                        </div>
                        <select name="pelanggan_id" id="pelanggan-select" required
                            class="w-full px-3.5 py-2.5 text-sm bg-cream border border-cahaya-200 rounded-xl text-cahaya-900">
                            @foreach ($pelanggans as $p)
                                <option value="{{ $p->id }}">{{ $p->id_pelanggan }} — {{ $p->nama_pelanggan }} ({{ $p->jenis_pelanggan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-2">Metode Pembayaran &amp; Rekening Kas Masuk *</label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @php
                                $metodes = [
                                    ['val' => 'Tunai / Kas', 'label' => 'Tunai / Kas', 'icon' => 'banknote', 'akun' => '1-1110 • Kas Toko Cahaya Bangunan'],
                                    ['val' => 'Bank BCA', 'label' => 'Bank BCA', 'icon' => 'landmark', 'akun' => '1-1130 • Bank BCA Giro Penerimaan'],
                                    ['val' => 'Bank Mandiri', 'label' => 'Bank Mandiri', 'icon' => 'landmark', 'akun' => '1-1140 • Bank Mandiri Operasional'],
                                    ['val' => 'Bank BRI', 'label' => 'Bank BRI', 'icon' => 'landmark', 'akun' => '1-1150 • Bank BRI Transfer'],
                                    ['val' => 'Piutang / 14H', 'label' => 'Piutang / 14H', 'icon' => 'calendar-clock', 'akun' => '1-1200 • Piutang Usaha'],
                                ];
                            @endphp
                            @foreach ($metodes as $idx => $m)
                                <label class="cursor-pointer">
                                    <input type="radio" name="metode_pembayaran" value="{{ $m['val'] }}" data-akun="{{ $m['akun'] }}"
                                        {{ $idx === 0 ? 'checked' : '' }} onchange="updateSummary()" class="peer sr-only">
                                    <div class="p-2.5 rounded-xl border border-cahaya-200 bg-cream text-cahaya-800 peer-checked:bg-cahaya-800 peer-checked:text-white peer-checked:border-cahaya-800 flex flex-col items-center gap-1 text-center transition">
                                        <i data-lucide="{{ $m['icon'] }}" class="w-4 h-4"></i>
                                        <span class="text-[11px] font-bold">{{ $m['label'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">Catatan Pengiriman / Referensi PO Proyek (Opsional)</label>
                        <textarea name="catatan_pengiriman" rows="2" placeholder="Contoh: No. PO Kontraktor: PO-MP-4402. Alamat Drop Material: Proyek Ruko Greenland..."
                            class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900"></textarea>
                    </div>
                </div>

                <!-- Action Bar Above Items -->
                <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('transaksi.index') }}" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Batal</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right text-xs">
                            <p class="text-[10px] font-bold uppercase text-cahaya-600">Siap Posting Faktur:</p>
                            <p class="font-mono font-bold text-cahaya-900" id="header-ready-total">{{ $nextIdTransaksi }} (Rp 0)</p>
                        </div>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-bold shadow-sm transition">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            Simpan &amp; Terbitkan Faktur Transaksi
                        </button>
                    </div>
                </div>

                <!-- Rincian Barang Table -->
                <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-cahaya-900">Rincian Barang Material (DETAIL_TRANSAKSI)</h3>
                        <span class="text-[11px] text-cahaya-600">Otomatis memotong stok gudang</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="items-table">
                            <thead>
                                <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                                    <th class="py-3 px-4 w-10">No</th>
                                    <th class="py-3 px-3">Pilih Barang (FK: ID_BARANG)</th>
                                    <th class="py-3 px-3 text-center">Satuan</th>
                                    <th class="py-3 px-3 text-center w-24">Jumlah</th>
                                    <th class="py-3 px-3 text-right">Harga Satuan</th>
                                    <th class="py-3 px-3 text-right">Subtotal</th>
                                    <th class="py-3 px-3 w-10"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body" class="divide-y divide-cahaya-100 text-xs">
                                <!-- Rows injected via JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 border-t border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-cream/40">
                        <button type="button" onclick="addItemRow()"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-900 text-xs font-bold border border-cahaya-200 transition">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            + Tambah Baris Barang
                        </button>
                        <span class="text-[11px] text-cahaya-600 flex items-center gap-1.5">
                            <i data-lucide="info" class="w-3.5 h-3.5 text-cahaya-500"></i>
                            Nilai persediaan otomatis terintegrasi dengan Akun Persediaan (1-1300)
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right 4 Cols: Ringkasan Finansial & Pratinjau Jurnal -->
            <div class="lg:col-span-4 space-y-5">
                <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
                    <div class="flex items-center justify-between pb-3 border-b border-cahaya-100 mb-4">
                        <h3 class="text-base font-bold text-cahaya-900 flex items-center gap-2">
                            <i data-lucide="calculator" class="w-4 h-4 text-cahaya-500"></i>
                            Ringkasan Finansial
                        </h3>
                        <span class="text-[10px] font-bold uppercase text-cahaya-600">Rekap Otomatis</span>
                    </div>

                    <div class="space-y-2.5 text-xs mb-4">
                        <div class="flex justify-between">
                            <span class="text-cahaya-600">Kuantitas Material:</span>
                            <span class="font-bold text-cahaya-900" id="sum-qty">0 Item (0 Qty Fisik)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-cahaya-600">Subtotal Penjualan:</span>
                            <span class="font-bold font-mono text-cahaya-900" id="sum-subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-cahaya-600">PPN (0% Non-BKP):</span>
                            <span class="font-mono text-cahaya-600">Rp 0</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-cahaya-800 text-white p-5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-cahaya-300">Total Pendapatan Bersih</p>
                        <p class="text-3xl font-extrabold font-mono mt-1" id="sum-grand-total">Rp 0</p>
                        <div class="mt-4 pt-3 border-t border-white/15 text-[11px] text-cahaya-200 space-y-1">
                            <p class="font-bold text-white">Posting Otomatis Jurnal Penjualan:</p>
                            <p id="preview-debit">[D] 1-1110 Kas Toko : Rp 0</p>
                            <p id="preview-kredit">[K] 4-1100 Pendapatan Material : Rp 0</p>
                        </div>
                    </div>
                </div>

                <!-- Pratinjau Ayat Jurnal -->
                <div class="bg-white rounded-2xl p-5 border border-cahaya-200 shadow-sm">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-cahaya-800 mb-3">Pratinjau Ayat Jurnal Double-Entry</h4>
                    <div class="space-y-2.5">
                        <div class="p-3 rounded-xl bg-cream border border-cahaya-200 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-cahaya-900" id="jurnal-debit-label">1-1110 • Kas Toko Cahaya Bangunan</p>
                                <p class="text-[11px] text-cahaya-500">Aset Lancar (Bertambah)</p>
                            </div>
                            <div class="text-right font-mono">
                                <span class="text-[10px] uppercase text-cahaya-600 block">Debit</span>
                                <span class="font-bold text-cahaya-900" id="jurnal-debit-val">Rp 0</span>
                            </div>
                        </div>
                        <div class="p-3 rounded-xl bg-cream border border-cahaya-200 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-cahaya-900">4-1100 • Pendapatan Penjualan Material</p>
                                <p class="text-[11px] text-cahaya-500">Pendapatan Operasional (Bertambah)</p>
                            </div>
                            <div class="text-right font-mono">
                                <span class="text-[10px] uppercase text-cahaya-600 block">Kredit</span>
                                <span class="font-bold text-cahaya-900" id="jurnal-kredit-val">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs font-bold text-emerald-800">
                        <span class="flex items-center gap-1.5"><i data-lucide="shield-check" class="w-4 h-4"></i> Status Jurnal: Seimbang</span>
                        <span class="font-mono">Δ 0.00</span>
                    </div>
                </div>

                <!-- Petunjuk -->
                <div class="bg-cahaya-100/70 rounded-2xl p-4 border border-cahaya-200 text-xs text-cahaya-800">
                    <p class="font-bold mb-1 flex items-center gap-1.5"><i data-lucide="lightbulb" class="w-4 h-4 text-cahaya-500"></i> Petunjuk Kasir &amp; Akuntan:</p>
                    <p class="leading-relaxed">Untuk pembelian sistem tempo/kredit, pilih opsi <span class="font-bold">"Piutang / 14H"</span> agar akun debit otomatis dialihkan ke <span class="font-bold font-mono">1-1200 Piutang Usaha</span>.</p>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        const barangs = @json($barangs);
        let rowIndex = 0;

        function formatRp(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num));
        }

        function addItemRow(defaultBarangId = null, defaultQty = 1) {
            const tbody = document.getElementById('items-body');
            const idx = rowIndex++;
            const selectedId = defaultBarangId || (barangs[0] ? barangs[0].id : '');

            let optionsHtml = barangs.map(b =>
                `<option value="${b.id}" data-harga="${b.harga_jual}" data-satuan="${b.satuan}" ${b.id == selectedId ? 'selected' : ''}>
                    ${b.id_barang} - ${b.nama_barang} (Stok: ${b.stok} ${b.satuan})
                </option>`
            ).join('');

            const tr = document.createElement('tr');
            tr.className = 'item-row hover:bg-cream/40';
            tr.innerHTML = `
                <td class="py-3 px-4 font-mono text-cahaya-600 row-num">1</td>
                <td class="py-3 px-3">
                    <select name="items[${idx}][barang_id]" onchange="updateSummary()" class="barang-select w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900 font-medium">
                        ${optionsHtml}
                    </select>
                </td>
                <td class="py-3 px-3 text-center">
                    <span class="satuan-badge px-2 py-1 rounded-lg bg-cahaya-100 text-cahaya-800 text-[11px] font-semibold">-</span>
                </td>
                <td class="py-3 px-3">
                    <input type="number" name="items[${idx}][jumlah]" value="${defaultQty}" min="1" oninput="updateSummary()"
                        class="qty-input w-full px-2.5 py-1.5 text-center text-xs bg-cream border border-cahaya-200 rounded-xl font-mono font-bold">
                </td>
                <td class="py-3 px-3 text-right font-mono text-cahaya-800 harga-cell">Rp 0</td>
                <td class="py-3 px-3 text-right font-mono font-bold text-cahaya-900 subtotal-cell">Rp 0</td>
                <td class="py-3 px-3 text-center">
                    <button type="button" onclick="removeRow(this)" class="p-1 rounded-lg text-red-600 hover:bg-red-50">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            lucide.createIcons();
            updateSummary();
        }

        function removeRow(btn) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length <= 1) return;
            btn.closest('tr').remove();
            updateSummary();
        }

        function updateSummary() {
            const rows = document.querySelectorAll('.item-row');
            let grandTotal = 0;
            let totalQty = 0;

            rows.forEach((row, i) => {
                row.querySelector('.row-num').innerText = i + 1;
                const select = row.querySelector('.barang-select');
                const opt = select.options[select.selectedIndex];
                const harga = parseFloat(opt.getAttribute('data-harga') || 0);
                const satuan = opt.getAttribute('data-satuan') || '-';
                const qty = parseInt(row.querySelector('.qty-input').value || 0);
                const sub = harga * qty;

                row.querySelector('.satuan-badge').innerText = satuan;
                row.querySelector('.harga-cell').innerText = formatRp(harga);
                row.querySelector('.subtotal-cell').innerText = formatRp(sub);

                grandTotal += sub;
                totalQty += qty;
            });

            const checkedMetode = document.querySelector('input[name="metode_pembayaran"]:checked');
            const akunLabel = checkedMetode ? checkedMetode.getAttribute('data-akun') : '1-1110 • Kas Toko';

            document.getElementById('sum-qty').innerText = `${rows.length} Item Material (${totalQty} Qty Fisik)`;
            document.getElementById('sum-subtotal').innerText = formatRp(grandTotal);
            document.getElementById('sum-grand-total').innerText = formatRp(grandTotal);
            document.getElementById('header-ready-total').innerText = `{{ $nextIdTransaksi }} (${formatRp(grandTotal)})`;
            document.getElementById('preview-debit').innerText = `[D] ${akunLabel} : ${formatRp(grandTotal)}`;
            document.getElementById('preview-kredit').innerText = `[K] 4-1100 Pendapatan Material : ${formatRp(grandTotal)}`;
            document.getElementById('jurnal-debit-label').innerText = akunLabel;
            document.getElementById('jurnal-debit-val').innerText = formatRp(grandTotal);
            document.getElementById('jurnal-kredit-val').innerText = formatRp(grandTotal);
        }

        // Initialize with 1 default row
        if (barangs.length > 0) {
            addItemRow(barangs[0].id, 10);
        }
    </script>
    @endpush
@endsection
