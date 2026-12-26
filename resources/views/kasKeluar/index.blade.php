@extends('layout.app')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-cahaya-600 mb-1">Buku Kas Harian &gt; <span class="text-cahaya-900">Kas Keluar</span></p>
            <h1 class="text-2xl font-extrabold text-cahaya-900">Riwayat Kas Keluar</h1>
        </div>
        <a href="{{ route('kaskeluar.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kas Keluar
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-cahaya-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cahaya-100/70 border-b border-cahaya-200 text-[11px] font-bold uppercase tracking-wider text-cahaya-700">
                        <th class="py-3.5 px-5">No. Ref</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 px-4 text-right">Jumlah</th>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cahaya-100 text-sm">
                    @forelse ($dataKasKeluar as $kasKeluar)
                        <tr class="hover:bg-cream/60">
                            <td class="py-3.5 px-5 font-mono text-xs font-bold text-cahaya-700">{{ $kasKeluar->nomor_referensi }}</td>
                            <td class="py-3.5 px-4 text-xs text-cahaya-700">{{ $kasKeluar->tanggal }}</td>
                            <td class="py-3.5 px-4 text-xs text-cahaya-900">{{ $kasKeluar->keterangan }}</td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-xs text-red-600">- Rp {{ number_format($kasKeluar->jumlah, 2, ',', '.') }}</td>
                            <td class="py-3.5 px-5 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('kaskeluar.edit', $kasKeluar->id) }}" class="p-1.5 rounded-lg text-cahaya-700 hover:bg-cahaya-100">
                                        <i data-lucide="square-pen" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('kaskeluar.destroy', $kasKeluar->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-xs text-cahaya-600">Belum ada data kas keluar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
