<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Dashboard';
        $tahun = $request->input('tahun', Transaksi::max(DB::raw('YEAR(tanggal_transaksi)')) ?? date('Y'));

        $totalPendapatan = Transaksi::sum('total_pendapatan');
        $jumlahTransaksi = Transaksi::count();
        $totalSku = Barang::count();
        $totalKategori = Kategori::count();
        $totalPelanggan = Pelanggan::count();
        $pelangganKontraktor = Pelanggan::where('plafon_piutang', '>', 0)->count();
        $pelangganRetail = $totalPelanggan - $pelangganKontraktor;

        // Monthly trend (Jan - Dec)
        $monthlyRaw = Transaksi::selectRaw('MONTH(tanggal_transaksi) as bulan, SUM(total_pendapatan) as total')
            ->whereYear('tanggal_transaksi', $tahun)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyTrend = [];
        $maxMonthly = 1;
        for ($m = 1; $m <= 12; $m++) {
            $val = (float) ($monthlyRaw[$m] ?? 0);
            if ($val > $maxMonthly) {
                $maxMonthly = $val;
            }
            $monthlyTrend[] = [
                'label' => $bulanNames[$m - 1],
                'total' => $val,
            ];
        }

        // Top categories
        $topCategoriesRaw = DB::table('detail_transaksis')
            ->join('barangs', 'detail_transaksis.barang_id', '=', 'barangs.id')
            ->join('kategoris', 'barangs.kategori_id', '=', 'kategoris.id')
            ->select('kategoris.nama_kategori', DB::raw('SUM(detail_transaksis.subtotal) as total'))
            ->groupBy('kategoris.id', 'kategoris.nama_kategori')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $totalCategorySales = $topCategoriesRaw->sum('total') ?: 1;
        $topCategories = $topCategoriesRaw->map(function ($cat) use ($totalCategorySales) {
            $cat->persen = round(($cat->total / $totalCategorySales) * 100);
            return $cat;
        });

        $transaksiTerbaru = Transaksi::with(['pelanggan', 'details.barang'])
            ->orderByDesc('tanggal_transaksi')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'title',
            'tahun',
            'totalPendapatan',
            'jumlahTransaksi',
            'totalSku',
            'totalKategori',
            'totalPelanggan',
            'pelangganKontraktor',
            'pelangganRetail',
            'monthlyTrend',
            'maxMonthly',
            'topCategories',
            'transaksiTerbaru'
        ));
    }
}
