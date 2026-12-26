@extends('layout.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white rounded-2xl p-6 border border-cahaya-200 shadow-sm">
        <h1 class="text-xl font-extrabold text-cahaya-900 mb-4">Edit Kas Keluar</h1>
        <form action="{{ route('kaskeluar.update', $kasKeluar->id) }}" method="POST" class="space-y-4">
            @method('PUT')
            @csrf
            <div>
                <label for="nomor_referensi" class="block text-xs font-bold text-cahaya-800 mb-1">No. Referensi</label>
                <input type="text" id="nomor_referensi" name="nomor_referensi" value="{{ $kasKeluar->nomor_referensi }}" readonly
                    class="w-full px-3.5 py-2 text-xs bg-cahaya-100 border border-cahaya-200 rounded-xl font-mono">
            </div>
            <div>
                <label for="tanggal" class="block text-xs font-bold text-cahaya-800 mb-1">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $kasKeluar->tanggal }}" required
                    class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">
            </div>
            <div>
                <label for="jumlah" class="block text-xs font-bold text-cahaya-800 mb-1">Jumlah (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ $kasKeluar->jumlah }}" required
                    class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl font-mono">
            </div>
            <div>
                <label for="keterangan" class="block text-xs font-bold text-cahaya-800 mb-1">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3"
                    class="w-full px-3.5 py-2 text-xs bg-cream border border-cahaya-200 rounded-xl">{{ $kasKeluar->keterangan }}</textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('kaskeluar.index') }}" class="px-4 py-2 rounded-xl border border-cahaya-200 text-xs font-semibold text-cahaya-700">Kembali</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-cahaya-800 hover:bg-cahaya-900 text-white text-xs font-semibold">Simpan</button>
            </div>
        </form>
    </div>
@endsection
