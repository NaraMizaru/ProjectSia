<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Laporan Pendapatan';

        $preset = $request->input('preset');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($preset === 'bulan_ini') {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
        } elseif ($preset === 'bulan_lalu') {
            $startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        } elseif ($preset === 'kuartal_iv') {
            $y = date('Y');
            $startDate = "{$y}-10-01";
            $endDate = "{$y}-12-31";
        } elseif ($preset === 'tahun_berjalan') {
            $startDate = Carbon::now()->startOfYear()->toDateString();
            $endDate = Carbon::now()->endOfYear()->toDateString();
        }

        $query = Transaksi::with(['pelanggan', 'details.barang']);

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_transaksi', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $allFiltered = (clone $query)->get();
        $totalPendapatanBruto = $allFiltered->sum('total_pendapatan');
        $jumlahTransaksi = $allFiltered->count();
        $rataRataOmset = $jumlahTransaksi > 0 ? $totalPendapatanBruto / $jumlahTransaksi : 0;

        $transaksiIds = $allFiltered->pluck('id');
        $totalKuantitasFisik = $transaksiIds->isNotEmpty()
            ? DetailTransaksi::whereIn('transaksi_id', $transaksiIds)->sum('jumlah')
            : 0;

        $transaksis = $query->orderByDesc('tanggal_transaksi')->paginate(10)->withQueryString();

        // Monthly chart for year
        $tahun = $startDate ? Carbon::parse($startDate)->year : (Transaksi::max(DB::raw('YEAR(tanggal_transaksi)')) ?? date('Y'));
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
        $ytdTotal = array_sum(array_column($monthlyTrend, 'total'));

        return view('laporan.index', compact(
            'title',
            'startDate',
            'endDate',
            'preset',
            'tahun',
            'totalPendapatanBruto',
            'jumlahTransaksi',
            'rataRataOmset',
            'totalKuantitasFisik',
            'transaksis',
            'monthlyTrend',
            'maxMonthly',
            'ytdTotal'
        ));
    }

    public function exportCsv(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'details.barang']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_transaksi', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transaksis = $query->orderByDesc('tanggal_transaksi')->get();
        $fileName = 'laporan-pendapatan-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Tanggal Transaksi', 'ID Transaksi', 'No Faktur', 'Nama Pelanggan', 'Metode Bayar', 'Total Pendapatan']);
            foreach ($transaksis as $i => $t) {
                fputcsv($file, [
                    $i + 1,
                    $t->tanggal_transaksi->format('Y-m-d H:i'),
                    $t->id_transaksi,
                    $t->no_faktur,
                    $t->pelanggan->nama_pelanggan ?? '-',
                    $t->metode_pembayaran,
                    $t->total_pendapatan,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
