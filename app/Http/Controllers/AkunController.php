<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Daftar Akun (Chart of Accounts)';

        $query = Akun::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_akun', 'like', "%{$search}%")
                  ->orWhere('kode_akun', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_akun')) {
            $query->where('kategori_akun', $request->kategori_akun);
        }

        if ($request->filled('saldo_normal')) {
            $query->where('saldo_normal', $request->saldo_normal);
        }

        $akuns = $query->orderBy('kode_akun')->paginate(12)->withQueryString();

        $totalAkunAktif = Akun::where('status_aktif', true)->count();
        $totalAsetKas = Akun::whereIn('kategori_akun', ['Aset Lancar', 'Piutang Usaha', 'Persediaan'])->count();
        $totalPendapatan = Akun::where('kategori_akun', 'like', 'Pendapatan%')->count();
        $kategoriList = ['Aset Lancar', 'Piutang Usaha', 'Persediaan', 'Pendapatan Usaha', 'Pendapatan Lain-lain'];

        return view('akun.index', compact(
            'title',
            'akuns',
            'totalAkunAktif',
            'totalAsetKas',
            'totalPendapatan',
            'kategoriList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_akun' => 'required|string|max:20|unique:akuns,kode_akun',
            'nama_akun' => 'required|string|max:150',
            'kategori_akun' => 'required|string|max:60',
            'saldo_normal' => 'required|in:Debit,Kredit',
            'keterangan' => 'nullable|string',
        ]);

        $validated['status_aktif'] = true;
        Akun::create($validated);

        return redirect()->route('akun.index')->with('success', 'Akun COA berhasil ditambahkan.');
    }

    public function update(Request $request, Akun $akun)
    {
        $validated = $request->validate([
            'kode_akun' => 'required|string|max:20|unique:akuns,kode_akun,' . $akun->id,
            'nama_akun' => 'required|string|max:150',
            'kategori_akun' => 'required|string|max:60',
            'saldo_normal' => 'required|in:Debit,Kredit',
            'keterangan' => 'nullable|string',
            'status_aktif' => 'nullable|boolean',
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif', true);
        $akun->update($validated);

        return redirect()->route('akun.index')->with('success', 'Akun COA berhasil diperbarui.');
    }

    public function destroy(Akun $akun)
    {
        if ($akun->detailJurnals()->exists()) {
            return redirect()->route('akun.index')->with('error', 'Akun tidak dapat dihapus karena sudah digunakan di jurnal umum.');
        }

        $akun->delete();
        return redirect()->route('akun.index')->with('success', 'Akun COA berhasil dihapus.');
    }

    public function exportCsv()
    {
        $akuns = Akun::orderBy('kode_akun')->get();
        $fileName = 'chart-of-accounts-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($akuns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Akun', 'Nama Akun', 'Kategori Akun', 'Saldo Normal', 'Status', 'Keterangan']);
            foreach ($akuns as $a) {
                fputcsv($file, [
                    $a->kode_akun,
                    $a->nama_akun,
                    $a->kategori_akun,
                    $a->saldo_normal,
                    $a->status_aktif ? 'Aktif' : 'Nonaktif',
                    $a->keterangan,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
