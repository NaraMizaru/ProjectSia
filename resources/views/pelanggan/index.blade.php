@extends('layout.app')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">
                Sistem Akuntansi &gt; Master Data &gt; <span class="text-cahaya-900">Data Pelanggan</span>
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-cahaya-900 tracking-tight">Manajemen Data Pelanggan</h1>
            <p class="text-sm text-cahaya-600 mt-1">
                Pengelolaan direktori mitra kontraktor, pemborong, dan pelanggan retail pembeli bahan bangunan untuk pencatatan faktur pendapatan &amp; piutang usaha.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-700 flex items-center justify-center">
                    <i data-lucide="building" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-cahaya-600">Total Pelanggan</p>
                    <p class="text-lg font-extrabold text-cahaya-900 leading-tight">{{ $totalPelanggan }} <span class="text-xs font-semibold text-cahaya-600">Entitas</span></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl px-4 py-3 border border-cahaya-200 shadow-sm flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cahaya-100 text-cahaya-700 flex items-center justify-center">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-cahaya-600">Transaksi Aktif</p>
                    <p class="text-lg font-extrabold text-cahaya-900 leading-tight">{{ $transaksiBulanIni }} <span class="text-xs font-semibold text-cahaya-600">Faktur</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl p-4 border border-cahaya-200 shadow-sm mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form action="{{ route('pelanggan.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <div class="relative flex-1 min-w-[220px]">
                <i data-lucide="search" class="w-4 h-4 text-cahaya-600 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan, ID pelanggan, no. telp..."
                    class="w-full pl-10 pr-4 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-900 focus:outline-none">
            </div>
            <select name="jenis_pelanggan" onchange="this.form.submit()"
                class="px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl text-cahaya-800 font-medium">
                <option value="">Semua Jenis Pelanggan</option>
                @foreach ($jenisList as $j)
                    <option value="{{ $j }}" {{ request('jenis_pelanggan') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 text-xs font-semibold">Cari</button>
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('pelanggan.export.csv') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-cahaya-100 hover:bg-cahaya-200 text-cahaya-800 text-xs font-semibold transition">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                Ekspor Data
            </a>
            <button type="button" onclick="openPelangganModal()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm transition">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                Tambah Pelanggan
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden mb-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">ID Pelanggan</th>
                        <th class="py-3.5 px-4">Nama Pelanggan</th>
                        <th class="py-3.5 px-4">Alamat Operasional</th>
                        <th class="py-3.5 px-4">Nomor Telepon</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($pelanggans as $p)
                        <tr class="hover:bg-cream/60 transition">
                            <td class="py-4 px-5 font-mono text-xs font-bold text-cahaya-500 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-cahaya-100 border border-cahaya-200">{{ $p->id_pelanggan }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-cahaya-900 text-sm">{{ $p->nama_pelanggan }}</p>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="px-2.5 py-0.5 rounded-full bg-cahaya-100 text-cahaya-800 text-[11px] font-semibold">{{ $p->jenis_pelanggan }}</span>
                                    <span class="text-[11px] text-cahaya-600">
                                        @if ($p->plafon_piutang > 0)
                                            • Plafon Piutang: Rp {{ number_format($p->plafon_piutang, 0, ',', '.') }}
                                        @elseif ($p->tempo_hari > 0)
                                            • Tempo {{ $p->tempo_hari }} Hari
                                        @else
                                            • Transaksi Tunai
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-xs text-cahaya-700 max-w-xs">
                                <div class="flex items-start gap-1.5">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-cahaya-500 shrink-0 mt-0.5"></i>
                                    <span>{{ $p->alamat ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-xs font-mono text-cahaya-800 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-cahaya-500"></i>
                                    <span>{{ $p->telepon ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='editPelanggan(@json($p))'
                                        class="p-1.5 rounded-lg text-cahaya-700 hover:bg-cahaya-100 transition" title="Edit Pelanggan">
                                        <i data-lucide="square-pen" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data pelanggan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Pelanggan">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-cahaya-600">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-cahaya-200 flex items-center justify-between text-xs text-cahaya-600">
            <span>Menampilkan {{ $pelanggans->firstItem() ?? 0 }} - {{ $pelanggans->lastItem() ?? 0 }} dari {{ $pelanggans->total() }} entitas pelanggan</span>
            <div>{{ $pelanggans->links('pagination::tailwind') }}</div>
        </div>
    </div>

    <!-- ERD Note -->
    <div class="bg-cahaya-100/70 rounded-2xl p-4 border border-cahaya-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-white border border-cahaya-200 flex items-center justify-center text-cahaya-700 shrink-0">
                <i data-lucide="git-branch" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="font-bold text-cahaya-900 uppercase tracking-wider text-[11px]">Relasi Entitas ERD SIA: PELANGGAN</p>
                <p class="text-cahaya-700">Tabel terhubung dengan relasi 1:N ke entitas <span class="font-bold">TRANSAKSI</span> dan buku pembantu <span class="font-bold">PIUTANG_USAHA</span>.</p>
            </div>
        </div>
        <span class="px-3 py-1.5 rounded-xl bg-white border border-cahaya-200 font-mono text-[11px] text-cahaya-800">PK: id_pelanggan (VARCHAR)</span>
    </div>

    <!-- Modal Tambah / Edit Pelanggan -->
    <div id="pelanggan-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-cahaya-900/50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-cahaya-200 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-cahaya-200 mb-4">
                <h3 class="text-lg font-bold text-cahaya-900" id="plg-modal-title">Tambah Data Pelanggan</h3>
                <button type="button" onclick="closePelangganModal()" class="text-cahaya-600 hover:text-cahaya-900">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="pelanggan-form" action="{{ route('pelanggan.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="plg-method" value="POST">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">ID Pelanggan *</label>
                        <input type="text" name="id_pelanggan" id="plg-id" value="{{ $nextIdPelanggan }}" required
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Jenis Pelanggan *</label>
                        <select name="jenis_pelanggan" id="plg-jenis" class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                            <option value="Kontraktor Proyek">Kontraktor Proyek</option>
                            <option value="Pelanggan Retail">Pelanggan Retail</option>
                            <option value="Pengembang Properti">Pengembang Properti</option>
                            <option value="Sub-Distributor">Sub-Distributor</option>
                            <option value="Mandor / Pemborong">Mandor / Pemborong</option>
                            <option value="Renovasi Pribadi">Renovasi Pribadi</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Nama Pelanggan / Perusahaan *</label>
                    <input type="text" name="nama_pelanggan" id="plg-nama" required placeholder="Contoh: CV Mandiri Perkasa"
                        class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Plafon Piutang (Rp)</label>
                        <input type="number" name="plafon_piutang" id="plg-plafon" value="0" min="0"
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-cahaya-800 mb-1">Tempo Kredit (Hari)</label>
                        <input type="number" name="tempo_hari" id="plg-tempo" value="0" min="0"
                            class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Nomor Telepon</label>
                    <input type="text" name="telepon" id="plg-telepon" placeholder="0812-xxxx-xxxx"
                        class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-cahaya-800 mb-1">Alamat Operasional</label>
                    <textarea name="alamat" id="plg-alamat" rows="2" class="w-full px-3 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-cahaya-200">
                    <button type="button" onclick="closePelangganModal()" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700 hover:bg-cahaya-100">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openPelangganModal() {
            document.getElementById('plg-modal-title').innerText = 'Tambah Data Pelanggan';
            document.getElementById('pelanggan-form').action = "{{ route('pelanggan.store') }}";
            document.getElementById('plg-method').value = 'POST';
            document.getElementById('plg-id').value = "{{ $nextIdPelanggan }}";
            document.getElementById('plg-nama').value = '';
            document.getElementById('plg-plafon').value = 0;
            document.getElementById('plg-tempo').value = 0;
            document.getElementById('plg-telepon').value = '';
            document.getElementById('plg-alamat').value = '';
            const m = document.getElementById('pelanggan-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }

        function editPelanggan(p) {
            document.getElementById('plg-modal-title').innerText = 'Edit Pelanggan: ' + p.id_pelanggan;
            document.getElementById('pelanggan-form').action = "/pelanggan/" + p.id;
            document.getElementById('plg-method').value = 'PUT';
            document.getElementById('plg-id').value = p.id_pelanggan;
            document.getElementById('plg-jenis').value = p.jenis_pelanggan;
            document.getElementById('plg-nama').value = p.nama_pelanggan;
            document.getElementById('plg-plafon').value = parseInt(p.plafon_piutang || 0);
            document.getElementById('plg-tempo').value = p.tempo_hari || 0;
            document.getElementById('plg-telepon').value = p.telepon || '';
            document.getElementById('plg-alamat').value = p.alamat || '';
            const m = document.getElementById('pelanggan-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }

        function closePelangganModal() {
            const m = document.getElementById('pelanggan-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
    </script>
    @endpush
@endsection
