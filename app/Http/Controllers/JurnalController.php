<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\DetailJurnal;
use App\Models\Jurnal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JurnalController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Jurnal Umum';

        $query = Jurnal::with(['details.akun', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_jurnal', 'like', "%{$search}%")
                  ->orWhere('no_referensi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('bulan')) {
            $parts = explode('-', $request->bulan);
            if (count($parts) === 2) {
                $query->whereYear('tanggal_jurnal', $parts[0])->whereMonth('tanggal_jurnal', $parts[1]);
            }
        }

        if ($request->filled('akun_id')) {
            $akunId = $request->akun_id;
            $query->whereHas('details', function ($q) use ($akunId) {
                $q->where('akun_id', $akunId);
            });
        }

        $jurnals = $query->orderByDesc('tanggal_jurnal')->paginate(7)->withQueryString();

        $totalDebitAll = Jurnal::sum('total_debit');
        $totalKreditAll = Jurnal::sum('total_kredit');
        $selisih = abs($totalDebitAll - $totalKreditAll);
        $totalEntri = Jurnal::count();
        $totalBarisDetail = DetailJurnal::count();

        $akuns = Akun::where('status_aktif', true)->orderBy('kode_akun')->get();

        $nextSeq = Jurnal::count() + 1101;
        $nextIdJurnal = 'JRN-' . date('Y') . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        while (Jurnal::where('id_jurnal', $nextIdJurnal)->exists()) {
            $nextSeq++;
            $nextIdJurnal = 'JRN-' . date('Y') . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }

        return view('jurnal.index', compact(
            'title',
            'jurnals',
            'totalDebitAll',
            'totalKreditAll',
            'selisih',
            'totalEntri',
            'totalBarisDetail',
            'akuns',
            'nextIdJurnal'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jurnal' => 'required|string|max:30|unique:jurnals,id_jurnal',
            'tanggal_jurnal' => 'required|date',
            'no_referensi' => 'nullable|string|max:40',
            'keterangan' => 'required|string',
            'akun_debit_id' => 'required|exists:akuns,id',
            'akun_kredit_id' => 'required|exists:akuns,id',
            'nominal' => 'required|numeric|min:1',
        ]);

        $jurnal = DB::transaction(function () use ($request) {
            $jurnal = Jurnal::create([
                'id_jurnal' => $request->id_jurnal,
                'no_referensi' => $request->no_referensi,
                'tanggal_jurnal' => $request->tanggal_jurnal,
                'keterangan' => $request->keterangan,
                'total_debit' => $request->nominal,
                'total_kredit' => $request->nominal,
                'status_posting' => 'POSTED',
                'user_id' => Auth::id(),
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $request->akun_debit_id,
                'posisi_dr_cr' => 'D',
                'nominal' => $request->nominal,
                'memo_baris' => $request->keterangan,
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $request->akun_kredit_id,
                'posisi_dr_cr' => 'K',
                'nominal' => $request->nominal,
                'memo_baris' => $request->keterangan,
            ]);

            return $jurnal;
        });

        return redirect()->route('jurnal.show', $jurnal->id)->with('success', 'Jurnal umum berhasil ditambahkan.');
    }

    public function show(Jurnal $jurnal)
    {
        $title = 'Detail Jurnal Umum';
        $jurnal->load(['details.akun', 'user', 'transaksi.pelanggan']);
        $akuns = Akun::where('status_aktif', true)->orderBy('kode_akun')->get();

        return view('jurnal.show', compact('title', 'jurnal', 'akuns'));
    }

    public function storeDetail(Request $request, Jurnal $jurnal)
    {
        $validated = $request->validate([
            'akun_id' => 'required|exists:akuns,id',
            'posisi_dr_cr' => 'required|in:D,K',
            'nominal' => 'required|numeric|min:1',
            'memo_baris' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($jurnal, $validated) {
            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $validated['akun_id'],
                'posisi_dr_cr' => $validated['posisi_dr_cr'],
                'nominal' => $validated['nominal'],
                'memo_baris' => $validated['memo_baris'],
            ]);

            $this->recalculateJurnal($jurnal);
        });

        return redirect()->route('jurnal.show', $jurnal->id)->with('success', 'Baris ayat jurnal berhasil disisipkan.');
    }

    public function destroyDetail(Jurnal $jurnal, DetailJurnal $detail)
    {
        if ($detail->jurnal_id !== $jurnal->id) {
            abort(404);
        }

        DB::transaction(function () use ($jurnal, $detail) {
            $detail->delete();
            $this->recalculateJurnal($jurnal);
        });

        return redirect()->route('jurnal.show', $jurnal->id)->with('success', 'Baris ayat jurnal berhasil dihapus.');
    }

    private function recalculateJurnal(Jurnal $jurnal)
    {
        $totalDebit = DetailJurnal::where('jurnal_id', $jurnal->id)->where('posisi_dr_cr', 'D')->sum('nominal');
        $totalKredit = DetailJurnal::where('jurnal_id', $jurnal->id)->where('posisi_dr_cr', 'K')->sum('nominal');

        $jurnal->update([
            'total_debit' => $totalDebit,
            'total_kredit' => $totalKredit,
            'status_posting' => ($totalDebit > 0 && $totalDebit == $totalKredit) ? 'POSTED' : 'DRAFT',
        ]);
    }

    public function exportCsv()
    {
        $jurnals = Jurnal::with('details.akun')->orderByDesc('tanggal_jurnal')->get();
        $fileName = 'jurnal-umum-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($jurnals) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Jurnal', 'Tanggal', 'Referensi', 'Keterangan', 'Total Debit', 'Total Kredit', 'Status']);
            foreach ($jurnals as $j) {
                fputcsv($file, [
                    $j->id_jurnal,
                    $j->tanggal_jurnal->format('Y-m-d H:i'),
                    $j->no_referensi ?? '-',
                    $j->keterangan,
                    $j->total_debit,
                    $j->total_kredit,
                    $j->status_posting,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
