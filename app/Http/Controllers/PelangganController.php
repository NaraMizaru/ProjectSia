<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Pelanggan';

        $query = Pelanggan::withCount('transaksis');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('id_pelanggan', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_pelanggan')) {
            $query->where('jenis_pelanggan', $request->jenis_pelanggan);
        }

        $pelanggans = $query->orderBy('id_pelanggan')->paginate(10)->withQueryString();
        $totalPelanggan = Pelanggan::count();
        $transaksiBulanIni = Transaksi::count();
        $jenisList = Pelanggan::select('jenis_pelanggan')->distinct()->pluck('jenis_pelanggan');

        $nextIdPelanggan = 'PLG-' . str_pad(Pelanggan::count() + 1, 3, '0', STR_PAD_LEFT);

        return view('pelanggan.index', compact(
            'title',
            'pelanggans',
            'totalPelanggan',
            'transaksiBulanIni',
            'jenisList',
            'nextIdPelanggan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|string|max:20|unique:pelanggans,id_pelanggan',
            'nama_pelanggan' => 'required|string|max:150',
            'jenis_pelanggan' => 'required|string|max:60',
            'plafon_piutang' => 'nullable|numeric|min:0',
            'tempo_hari' => 'nullable|integer|min:0',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
        ]);

        $validated['plafon_piutang'] = $validated['plafon_piutang'] ?? 0;
        $validated['tempo_hari'] = $validated['tempo_hari'] ?? 0;

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|string|max:20|unique:pelanggans,id_pelanggan,' . $pelanggan->id,
            'nama_pelanggan' => 'required|string|max:150',
            'jenis_pelanggan' => 'required|string|max:60',
            'plafon_piutang' => 'nullable|numeric|min:0',
            'tempo_hari' => 'nullable|integer|min:0',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksis()->exists()) {
            return redirect()->route('pelanggan.index')->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function exportCsv()
    {
        $pelanggans = Pelanggan::orderBy('id_pelanggan')->get();
        $fileName = 'data-pelanggan-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($pelanggans) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Pelanggan', 'Nama Pelanggan', 'Jenis Pelanggan', 'Plafon Piutang', 'Tempo (Hari)', 'Alamat', 'Telepon']);
            foreach ($pelanggans as $p) {
                fputcsv($file, [
                    $p->id_pelanggan,
                    $p->nama_pelanggan,
                    $p->jenis_pelanggan,
                    $p->plafon_piutang,
                    $p->tempo_hari,
                    $p->alamat,
                    $p->telepon,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
