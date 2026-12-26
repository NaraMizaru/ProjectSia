@extends('layout.app')

@section('content')
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Master Data &gt; <span class="text-cahaya-900">Data Barang &amp; Kategori</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Manajemen Data Barang &amp; Kategori</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pengelolaan master katalog persediaan material bangunan dan pengelompokan kategori produk untuk mendukung pencatatan akuntansi pendapatan kas, piutang, dan penerbitan faktur.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-700 flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-cahaya-900 leading-none">{{ number_format($totalSku, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-cahaya-600 mt-0.5">SKU Aktif</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-700 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-lg font-extrabold text-cahaya-900 leading-none">Rp {{ number_format($valuasiAset / 1000000, 2, ',', '.') }} Jt</p>
                    <p class="text-[11px] text-cahaya-600 mt-0.5">Valuasi Aset</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs & Sync Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div class="inline-flex p-1 rounded-2xl bg-cahaya-100 border border-cahaya-200">
            <a href="{{ route('barang.index', ['tab' => 'barang']) }}"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $tab === 'barang' ? 'bg-white text-cahaya-900 shadow-sm' : 'text-cahaya-700 hover:text-cahaya-900' }}">
                <i data-lucide="boxes" class="w-4 h-4"></i>
                <span>Data Barang (Material)</span>
                <span class="px-2 py-0.5 rounded-full bg-cahaya-100 text-cahaya-800 text-[10px]">{{ $totalSku }} SKU</span>
            </a>
            <a href="{{ route('barang.index', ['tab' => 'kategori']) }}"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $tab === 'kategori' ? 'bg-white text-cahaya-900 shadow-sm' : 'text-cahaya-700 hover:text-cahaya-900' }}">
                <i data-lucide="folder-plus" class="w-4 h-4"></i>
                <span>Kategori Produk</span>
                <span class="px-2 py-0.5 rounded-full bg-cahaya-100 text-cahaya-800 text-[10px]">{{ $kategoris->count() }} Kategori</span>
            </a>
        </div>
        <span class="text-xs text-cahaya-600 flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-cahaya-500"></span>
            Tersinkronisasi dengan Buku Besar Persediaan (Akun 1-1300)
        </span>
    </div>

    @if ($tab === 'barang')
        <!-- Filter & Action Toolbar -->
        <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form action="{{ route('barang.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative flex-1 min-w-[220px]">
                    <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang, ID SKU, atau spesifikasi..."
                        class="w-full pl-10 pr-4 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900 focus:outline-none focus:ring-2 focus:ring-cahaya-500/30">
                </div>
                <select name="kategori_id" onchange="this.form.submit()"
                    class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800 font-medium focus:outline-none">
                    <option value="">Semua Kategori ({{ $kategoris->count() }})</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="status_stok" onchange="this.form.submit()"
                    class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800 font-medium focus:outline-none">
                    <option value="">Status Stok: Semua</option>
                    <option value="aman" {{ request('status_stok') === 'aman' ? 'selected' : '' }}>Aman</option>
                    <option value="terbatas" {{ request('status_stok') === 'terbatas' ? 'selected' : '' }}>Terbatas</option>
                    <option value="kritis" {{ request('status_stok') === 'kritis' ? 'selected' : '' }}>Kritis</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 text-xs font-semibold transition">Filter</button>
            </form>

            <div class="flex items-center gap-2">
                <a href="{{ route('barang.export.csv') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 text-xs font-semibold transition">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    Ekspor CSV
                </a>
                <button type="button" onclick="openBarangModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm transition">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    Tambah Barang
                </button>
            </div>
        </div>

        <!-- Tabel Barang -->
        <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                            <th class="py-3.5 px-5">ID Barang</th>
                            <th class="py-3.5 px-4">Nama Barang &amp; Spesifikasi</th>
                            <th class="py-3.5 px-4">Kategori ERD</th>
                            <th class="py-3.5 px-4 text-right">Harga Jual / Satuan</th>
                            <th class="py-3.5 px-4 text-center">Status Stok</th>
                            <th class="py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cahaya-100 text-sm">
                        @forelse ($barangs as $b)
                            <tr class="hover:bg-cream/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-500 whitespace-nowrap">{{ $b->id_barang }}</td>
                                <td class="py-4 px-4">
                                    <p class="font-bold text-cahaya-900 text-sm">{{ $b->nama_barang }}</p>
                                    <p class="text-xs text-cahaya-600 mt-0.5">{{ $b->spesifikasi }}</p>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cahaya-100 text-cahaya-800 text-xs font-semibold border border-cahaya-200">
                                        <i data-lucide="tag" class="w-3 h-3 text-cahaya-500"></i>
                                        {{ $b->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <span class="font-bold text-cahaya-900 font-mono text-sm">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</span>
                                    <span class="text-xs text-cahaya-600">/ {{ $b->satuan }}</span>
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    @php $st = $b->status_stok; @endphp
                                    @if ($st === 'Kritis')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            {{ $b->stok }} {{ $b->satuan }} (Kritis)
                                        </span>
                                    @elseif ($st === 'Terbatas')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                            {{ $b->stok }} {{ $b->satuan }} (Terbatas)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            {{ $b->stok }} {{ $b->satuan }} (Aman)
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='editBarang(@json($b))'
                                            class="p-1.5 rounded-lg text-cahaya-700 hover:bg-cahaya-100 transition" title="Edit Barang">
                                            <i data-lucide="square-pen" class="w-4 h-4"></i>
                                        </button>
                                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Barang">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-cahaya-600">Tidak ada data barang yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
                <span>Menampilkan {{ $barangs->firstItem() ?? 0 }} - {{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} data barang</span>
                <div>{{ $barangs->links('pagination::tailwind') }}</div>
            </div>
        </div>
    @else
        <!-- Tab Kategori Produk -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm h-fit">
                <h3 class="text-base font-bold text-cahaya-900 mb-1" id="kat-form-title">Tambah Kategori Produk</h3>
                <p class="text-xs text-cahaya-600 mb-4">Kelompokkan material bangunan untuk pelaporan kategori terlaris.</p>

                <form id="kat-form" action="{{ route('kategori.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="_method" id="kat-method" value="POST">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Kode Kategori</label>
                        <input type="text" name="kode_kategori" id="kat-kode" value="{{ $nextKodeKategori }}" required
                            class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="kat-nama" required placeholder="Contoh: Atap & Plafon"
                            class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="kat-deskripsi" rows="3" placeholder="Keterangan ringkas material..."
                            class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl"></textarea>
                    </div>
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" onclick="resetKatForm()" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Reset</button>
                        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold">Simpan Kategori</button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                            <th class="py-3.5 px-5">Kode</th>
                            <th class="py-3.5 px-4">Nama Kategori &amp; Deskripsi</th>
                            <th class="py-3.5 px-4 text-center">Jumlah SKU</th>
                            <th class="py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cahaya-100 text-sm">
                        @foreach ($kategoris as $kat)
                            <tr class="hover:bg-cream/60">
                                <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-500">{{ $kat->kode_kategori }}</td>
                                <td class="py-4 px-4">
                                    <p class="font-bold text-cahaya-900 text-sm">{{ $kat->nama_kategori }}</p>
                                    <p class="text-xs text-cahaya-600 mt-0.5">{{ $kat->deskripsi }}</p>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-cahaya-100 text-cahaya-800 text-xs font-bold">{{ $kat->barangs_count }} SKU</span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='editKategori(@json($kat))' class="p-1.5 rounded-lg text-cahaya-700 hover:bg-cahaya-100">
                                            <i data-lucide="square-pen" class="w-4 h-4"></i>
                                        </button>
                                        <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Modal Tambah / Edit Barang -->
    <div id="barang-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-cahaya-900/50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-cahaya-200 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-cahaya-200 mb-4">
                <h3 class="text-lg font-bold text-cahaya-900" id="barang-modal-title">Tambah Data Barang</h3>
                <button type="button" onclick="closeBarangModal()" class="text-cahaya-600 hover:text-cahaya-900">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="barang-form" action="{{ route('barang.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="barang-method" value="POST">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">ID Barang *</label>
                        <input type="text" name="id_barang" id="brg-id" value="{{ $nextIdBarang }}" required
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Kategori *</label>
                        <select name="kategori_id" id="brg-kategori" required class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Nama Barang *</label>
                    <input type="text" name="nama_barang" id="brg-nama" required placeholder="Contoh: Semen Tiga Roda 50kg"
                        class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Spesifikasi Mutu</label>
                    <input type="text" name="spesifikasi" id="brg-spek" placeholder="Portland Composite Cement (PCC) SNI"
                        class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Satuan *</label>
                        <input type="text" name="satuan" id="brg-satuan" required placeholder="Sak / Btg / Pcs"
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" name="harga_jual" id="brg-harga" required min="0"
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Stok Awal *</label>
                        <input type="number" name="stok" id="brg-stok" required min="0"
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-cahaya-200">
                    <button type="button" onclick="closeBarangModal()" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openBarangModal() {
            document.getElementById('barang-modal-title').innerText = 'Tambah Data Barang';
            document.getElementById('barang-form').action = "{{ route('barang.store') }}";
            document.getElementById('barang-method').value = 'POST';
            document.getElementById('brg-id').value = "{{ $nextIdBarang }}";
            document.getElementById('brg-nama').value = '';
            document.getElementById('brg-spek').value = '';
            document.getElementById('brg-satuan').value = 'Sak';
            document.getElementById('brg-harga').value = '';
            document.getElementById('brg-stok').value = 50;
            const modal = document.getElementById('barang-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function editBarang(b) {
            document.getElementById('barang-modal-title').innerText = 'Edit Data Barang: ' + b.id_barang;
            document.getElementById('barang-form').action = "/barang/" + b.id;
            document.getElementById('barang-method').value = 'PUT';
            document.getElementById('brg-id').value = b.id_barang;
            document.getElementById('brg-kategori').value = b.kategori_id;
            document.getElementById('brg-nama').value = b.nama_barang;
            document.getElementById('brg-spek').value = b.spesifikasi || '';
            document.getElementById('brg-satuan').value = b.satuan;
            document.getElementById('brg-harga').value = parseInt(b.harga_jual);
            document.getElementById('brg-stok').value = b.stok;
            const modal = document.getElementById('barang-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBarangModal() {
            const modal = document.getElementById('barang-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function editKategori(kat) {
            document.getElementById('kat-form-title').innerText = 'Edit Kategori: ' + kat.kode_kategori;
            document.getElementById('kat-form').action = "/kategori/" + kat.id;
            document.getElementById('kat-method').value = 'PUT';
            document.getElementById('kat-kode').value = kat.kode_kategori;
            document.getElementById('kat-nama').value = kat.nama_kategori;
            document.getElementById('kat-deskripsi').value = kat.deskripsi || '';
        }

        function resetKatForm() {
            document.getElementById('kat-form-title').innerText = 'Tambah Kategori Produk';
            document.getElementById('kat-form').action = "{{ route('kategori.store') }}";
            document.getElementById('kat-method').value = 'POST';
            document.getElementById('kat-kode').value = "{{ $nextKodeKategori }}";
            document.getElementById('kat-nama').value = '';
            document.getElementById('kat-deskripsi').value = '';
        }
    </script>
    @endpush
@endsection
