@extends('layout.app')

@section('content')
    <!-- Header & KPI Pills -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Master Data &gt; <span class="text-cahaya-900">Daftar Akun (COA)</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Daftar Akun (Chart of Accounts)</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pengelolaan bagan akun standar akuntansi Toko Cahaya Bangunan untuk pencatatan penerimaan kas, piutang dagang, dan pengakuan pendapatan penjualan material.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Total Akun Aktif</p>
                <p class="text-xl font-extrabold text-cahaya-900 mt-0.5">{{ $totalAkunAktif }} <span class="text-xs font-normal text-cahaya-600">Akun</span></p>
            </div>
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Aset Lancar / Kas</p>
                <p class="text-xl font-extrabold text-cahaya-900 mt-0.5">{{ $totalAsetKas }} <span class="text-xs font-normal text-cahaya-600">Akun</span></p>
            </div>
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase text-cahaya-600">Akun Pendapatan</p>
                <p class="text-xl font-extrabold text-cahaya-900 mt-0.5">{{ $totalPendapatan }} <span class="text-xs font-normal text-cahaya-600">Akun</span></p>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form action="{{ route('akun.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <div class="relative flex-1 min-w-[200px]">
                <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama akun, kode akun..."
                    class="w-full pl-10 pr-4 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900">
            </div>
            <select name="kategori_akun" onchange="this.form.submit()" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ request('kategori_akun') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <select name="saldo_normal" onchange="this.form.submit()" class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800">
                <option value="">Saldo: Semua</option>
                <option value="Debit" {{ request('saldo_normal') === 'Debit' ? 'selected' : '' }}>Debit (D)</option>
                <option value="Kredit" {{ request('saldo_normal') === 'Kredit' ? 'selected' : '' }}>Kredit (K)</option>
            </select>
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('akun.export.csv') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 text-xs font-semibold transition">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                Ekspor COA
            </a>
            <button type="button" onclick="toggleAkunForm()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm transition">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                Tambah Akun Baru
            </button>
        </div>
    </div>

    <!-- Formulir Tambah / Koreksi Akun -->
    <div id="akun-form-card" class="bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm mb-6">
        <div class="flex items-center justify-between pb-3 border-b border-cahaya-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-cahaya-900" id="akun-form-title">Formulir Tambah / Koreksi Akun (Entitas AKUN)</h3>
                <p class="text-xs text-cahaya-600">Tambahkan akun rekening baru ke dalam bagan akun master Toko Cahaya Bangunan untuk menjaga sinkronisasi buku besar umum.</p>
            </div>
            <button type="button" onclick="resetAkunForm()" class="text-cahaya-600 hover:text-cahaya-900">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="akun-form" action="{{ route('akun.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="akun-method" value="POST">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1">Kode Akun *</label>
                    <input type="text" name="kode_akun" id="akun-kode" required placeholder="Contoh: 1-1160"
                        class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    <p class="text-[11px] text-cahaya-600 mt-1">Format standar: 1-XXXX (Aset), 4-XXXX (Pendapatan)</p>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1">Nama Akun *</label>
                    <input type="text" name="nama_akun" id="akun-nama" required placeholder="Contoh: Bank BRI Operasional Toko"
                        class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                    <p class="text-[11px] text-cahaya-600 mt-1">Keterangan akun yang muncul pada faktur &amp; laporan</p>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1">Kategori Akun *</label>
                    <select name="kategori_akun" id="akun-kategori" required class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-cahaya-600 mt-1">Klasifikasi pelaporan Laba Rugi &amp; Neraca</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">Saldo Normal *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="saldo_normal" id="saldo-debit" value="Debit" checked class="peer sr-only">
                            <div class="py-2 px-3 rounded-xl border border-cahaya-200 bg-cream text-cahaya-800 peer-checked:bg-cahaya-800 peer-checked:text-white text-xs font-bold text-center transition">
                                + Debit (D)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="saldo_normal" id="saldo-kredit" value="Kredit" class="peer sr-only">
                            <div class="py-2 px-3 rounded-xl border border-cahaya-200 bg-cream text-cahaya-800 peer-checked:bg-cahaya-800 peer-checked:text-white text-xs font-bold text-center transition">
                                - Kredit (K)
                            </div>
                        </label>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-cahaya-800 mb-1.5">Keterangan / Fungsi Akun (Opsional)</label>
                    <input type="text" name="keterangan" id="akun-keterangan" placeholder="Catatan penjelas batas otorisasi atau rincian peruntukan buku kas..."
                        class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="resetAkunForm()" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Reset / Batal</button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Bagan Akun -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-cahaya-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-cahaya-900 flex items-center gap-2">
                <i data-lucide="book-open" class="w-4 h-4 text-cahaya-500"></i>
                Bagan Akun Master Material &amp; Keuangan
            </h3>
            <span class="text-xs text-cahaya-600">Menampilkan {{ $akuns->count() }} dari {{ $akuns->total() }} total akun</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">Kode Akun</th>
                        <th class="py-3.5 px-4">Nama Akun &amp; Keterangan Fungsi</th>
                        <th class="py-3.5 px-4">Kategori Akun</th>
                        <th class="py-3.5 px-4 text-center">Saldo Normal</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @foreach ($akuns as $a)
                        <tr class="hover:bg-cream/60 transition">
                            <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-800 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-cahaya-100 border border-cahaya-200">{{ $a->kode_akun }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-cahaya-900 text-sm">{{ $a->nama_akun }}</p>
                                <p class="text-xs text-cahaya-600 mt-0.5">{{ $a->keterangan }}</p>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full bg-cahaya-100 text-cahaya-800 text-xs font-semibold">• {{ $a->kategori_akun }}</span>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if ($a->saldo_normal === 'Debit')
                                    <span class="px-2.5 py-1 rounded-lg bg-cream border border-cahaya-200 text-xs font-bold text-cahaya-800">Debit (D)</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-cahaya-200/70 border border-cahaya-300 text-xs font-bold text-cahaya-900">Kredit (K)</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                    {{ $a->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='editAkun(@json($a))' class="p-1.5 rounded-lg text-cahaya-700 hover:bg-cahaya-100" title="Edit Akun">
                                        <i data-lucide="square-pen" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('akun.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus Akun">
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
        <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
            <span>Menampilkan halaman {{ $akuns->currentPage() }} dari {{ $akuns->lastPage() }}</span>
            <div>{{ $akuns->links('pagination::tailwind') }}</div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleAkunForm() {
            const card = document.getElementById('akun-form-card');
            card.scrollIntoView({ behavior: 'smooth' });
            document.getElementById('akun-kode').focus();
        }

        function editAkun(a) {
            document.getElementById('akun-form-title').innerText = 'Koreksi Akun: ' + a.kode_akun;
            document.getElementById('akun-form').action = "/akun/" + a.id;
            document.getElementById('akun-method').value = 'PUT';
            document.getElementById('akun-kode').value = a.kode_akun;
            document.getElementById('akun-nama').value = a.nama_akun;
            document.getElementById('akun-kategori').value = a.kategori_akun;
            document.getElementById('akun-keterangan').value = a.keterangan || '';
            if (a.saldo_normal === 'Kredit') {
                document.getElementById('saldo-kredit').checked = true;
            } else {
                document.getElementById('saldo-debit').checked = true;
            }
            document.getElementById('akun-form-card').scrollIntoView({ behavior: 'smooth' });
        }

        function resetAkunForm() {
            document.getElementById('akun-form-title').innerText = 'Formulir Tambah / Koreksi Akun (Entitas AKUN)';
            document.getElementById('akun-form').action = "{{ route('akun.store') }}";
            document.getElementById('akun-method').value = 'POST';
            document.getElementById('akun-kode').value = '';
            document.getElementById('akun-nama').value = '';
            document.getElementById('akun-keterangan').value = '';
            document.getElementById('saldo-debit').checked = true;
        }
    </script>
    @endpush
@endsection
