<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Barang & Kategori';
        $tab = $request->input('tab', 'barang');

        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('id_barang', 'like', "%{$search}%")
                  ->orWhere('spesifikasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_stok')) {
            if ($request->status_stok === 'kritis') {
                $query->where('stok', '<=', 20);
            } elseif ($request->status_stok === 'terbatas') {
                $query->where('stok', '>', 20)->whereRaw('stok <= stok_minimum * 2');
            } elseif ($request->status_stok === 'aman') {
                $query->whereRaw('stok > stok_minimum * 2');
            }
        }

        $barangs = $query->orderBy('id_barang')->paginate(10)->withQueryString();
        $kategoris = Kategori::withCount('barangs')->orderBy('kode_kategori')->get();

        $totalSku = Barang::count();
        $valuasiAset = Barang::sum(DB::raw('harga_jual * stok'));

        $nextNumber = Barang::count() + 1;
        $nextIdBarang = 'BRG-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $nextKodeKategori = 'KAT-' . str_pad(Kategori::count() + 1, 2, '0', STR_PAD_LEFT);

        return view('barang.index', compact(
            'title',
            'tab',
            'barangs',
            'kategoris',
            'totalSku',
            'valuasiAset',
            'nextIdBarang',
            'nextKodeKategori'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|string|max:20|unique:barangs,id_barang',
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:150',
            'spesifikasi' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:30',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
        ]);

        $validated['stok_minimum'] = $validated['stok_minimum'] ?? 20;
        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'id_barang' => 'required|string|max:20|unique:barangs,id_barang,' . $barang->id,
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:150',
            'spesifikasi' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:30',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->detailTransaksis()->exists()) {
            return redirect()->route('barang.index')->with('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => 'required|string|max:20|unique:kategoris,kode_kategori',
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        Kategori::create($validated);

        return redirect()->route('barang.index', ['tab' => 'kategori'])->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => 'required|string|max:20|unique:kategoris,kode_kategori,' . $kategori->id,
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);

        return redirect()->route('barang.index', ['tab' => 'kategori'])->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroyKategori(Kategori $kategori)
    {
        if ($kategori->barangs()->exists()) {
            return redirect()->route('barang.index', ['tab' => 'kategori'])->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang.');
        }

        $kategori->delete();
        return redirect()->route('barang.index', ['tab' => 'kategori'])->with('success', 'Kategori produk berhasil dihapus.');
    }

    public function exportCsv()
    {
        $barangs = Barang::with('kategori')->orderBy('id_barang')->get();
        $fileName = 'data-barang-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($barangs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Barang', 'Nama Barang', 'Spesifikasi', 'Kategori', 'Satuan', 'Harga Jual', 'Stok', 'Status']);
            foreach ($barangs as $b) {
                fputcsv($file, [
                    $b->id_barang,
                    $b->nama_barang,
                    $b->spesifikasi,
                    $b->kategori->nama_kategori ?? '-',
                    $b->satuan,
                    $b->harga_jual,
                    $b->stok,
                    $b->status_stok,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
