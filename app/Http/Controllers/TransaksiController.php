<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Barang;
use App\Models\DetailJurnal;
use App\Models\DetailTransaksi;
use App\Models\Jurnal;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Transaksi Pendapatan';

        $query = Transaksi::with(['pelanggan', 'details.barang', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_transaksi', 'like', "%{$search}%")
                  ->orWhere('no_faktur', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', function ($pq) use ($search) {
                      $pq->where('nama_pelanggan', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $transaksis = $query->orderByDesc('tanggal_transaksi')->paginate(10)->withQueryString();
        $totalPendapatan = Transaksi::sum('total_pendapatan');
        $totalTransaksi = Transaksi::count();
        $totalLunas = Transaksi::where('status_pembayaran', 'Lunas')->sum('total_pendapatan');
        $totalPiutang = Transaksi::where('status_pembayaran', '!=', 'Lunas')->sum('total_pendapatan');

        return view('transaksi.index', compact(
            'title',
            'transaksis',
            'totalPendapatan',
            'totalTransaksi',
            'totalLunas',
            'totalPiutang'
        ));
    }

    public function create()
    {
        $title = 'Input Transaksi Pendapatan';
        $pelanggans = Pelanggan::orderBy('id_pelanggan')->get();
        $barangs = Barang::with('kategori')->orderBy('id_barang')->get();

        $nextSeq = Transaksi::count() + 886;
        $year = date('Y');
        $nextIdTransaksi = "TRX-{$year}-" . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        while (Transaksi::where('id_transaksi', $nextIdTransaksi)->exists()) {
            $nextSeq++;
            $nextIdTransaksi = "TRX-{$year}-" . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }
        $nextNoFaktur = "INV-CB-{$year}-" . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        return view('transaksi.create', compact(
            'title',
            'pelanggans',
            'barangs',
            'nextIdTransaksi',
            'nextNoFaktur'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|string|max:30|unique:transaksis,id_transaksi',
            'tanggal_transaksi' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'metode_pembayaran' => 'required|string|max:40',
            'catatan_pengiriman' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $transaksi = DB::transaction(function () use ($request) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($request->items as $item) {
                $barang = Barang::lockForUpdate()->findOrFail($item['barang_id']);
                $qty = (int) $item['jumlah'];
                $lineSubtotal = $barang->harga_jual * $qty;
                $subtotal += $lineSubtotal;

                $preparedItems[] = [
                    'barang' => $barang,
                    'jumlah' => $qty,
                    'harga_satuan' => $barang->harga_jual,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $statusPembayaran = $request->metode_pembayaran === 'Piutang / 14H' ? 'Piutang / Tempo' : 'Lunas';
            $noFaktur = str_replace('TRX-', 'INV-CB-', $request->id_transaksi);
            if (Transaksi::where('no_faktur', $noFaktur)->exists()) {
                $noFaktur .= '-' . rand(10, 99);
            }

            $trx = Transaksi::create([
                'id_transaksi' => $request->id_transaksi,
                'no_faktur' => $noFaktur,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'pelanggan_id' => $request->pelanggan_id,
                'user_id' => Auth::id(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => $statusPembayaran,
                'catatan_pengiriman' => $request->catatan_pengiriman,
                'subtotal' => $subtotal,
                'potongan_diskon' => 0,
                'ongkos_kirim' => 0,
                'total_pendapatan' => $subtotal,
            ]);

            foreach ($preparedItems as $pItem) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'barang_id' => $pItem['barang']->id,
                    'jumlah' => $pItem['jumlah'],
                    'harga_satuan' => $pItem['harga_satuan'],
                    'subtotal' => $pItem['subtotal'],
                ]);

                $pItem['barang']->decrement('stok', min($pItem['jumlah'], $pItem['barang']->stok));
            }

            // Auto-post paired double-entry Jurnal
            $debitCodeMap = [
                'Tunai / Kas' => '1-1110',
                'Bank BCA' => '1-1130',
                'Bank Mandiri' => '1-1140',
                'Bank BRI' => '1-1150',
                'Piutang / 14H' => '1-1200',
            ];
            $debitKode = $debitCodeMap[$request->metode_pembayaran] ?? '1-1110';
            $akunDebit = Akun::where('kode_akun', $debitKode)->first() ?? Akun::where('saldo_normal', 'Debit')->first();
            $akunKredit = Akun::where('kode_akun', '4-1100')->first() ?? Akun::where('saldo_normal', 'Kredit')->first();

            if ($akunDebit && $akunKredit) {
                $jrnSeq = Jurnal::count() + 1101;
                $idJurnal = 'JRN-' . date('Y') . '-' . str_pad($jrnSeq, 4, '0', STR_PAD_LEFT);
                while (Jurnal::where('id_jurnal', $idJurnal)->exists()) {
                    $jrnSeq++;
                    $idJurnal = 'JRN-' . date('Y') . '-' . str_pad($jrnSeq, 4, '0', STR_PAD_LEFT);
                }

                $pelangganNama = Pelanggan::find($request->pelanggan_id)->nama_pelanggan ?? 'Pelanggan';
                $jurnal = Jurnal::create([
                    'id_jurnal' => $idJurnal,
                    'no_referensi' => $trx->id_transaksi,
                    'tanggal_jurnal' => $trx->tanggal_transaksi,
                    'keterangan' => "Penjualan Material ({$trx->metode_pembayaran}) - {$pelangganNama} [{$trx->no_faktur}]",
                    'total_debit' => $subtotal,
                    'total_kredit' => $subtotal,
                    'status_posting' => 'POSTED',
                    'user_id' => Auth::id(),
                ]);

                DetailJurnal::create([
                    'jurnal_id' => $jurnal->id,
                    'akun_id' => $akunDebit->id,
                    'posisi_dr_cr' => 'D',
                    'nominal' => $subtotal,
                    'memo_baris' => "Penerimaan {$trx->metode_pembayaran} atas faktur {$trx->no_faktur}",
                ]);

                DetailJurnal::create([
                    'jurnal_id' => $jurnal->id,
                    'akun_id' => $akunKredit->id,
                    'posisi_dr_cr' => 'K',
                    'nominal' => $subtotal,
                    'memo_baris' => "Pengakuan pendapatan penjualan material {$trx->no_faktur}",
                ]);
            }

            return $trx;
        });

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', "Faktur {$transaksi->no_faktur} berhasil disimpan dan diposting ke Jurnal Umum.");
    }

    public function show(Transaksi $transaksi)
    {
        $title = 'Detail Transaksi Pendapatan';
        $transaksi->load(['pelanggan', 'user', 'details.barang.kategori', 'jurnal.details.akun']);
        $totalKuantitas = $transaksi->details->sum('jumlah');
        $terbilang = ucwords(trim($this->terbilang((int) $transaksi->total_pendapatan))) . ' Rupiah';

        return view('transaksi.show', compact('title', 'transaksi', 'totalKuantitas', 'terbilang'));
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $jurnal = Jurnal::where('no_referensi', $transaksi->id_transaksi)->first();
            if ($jurnal) {
                $jurnal->delete();
            }
            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi dan jurnal terkait berhasil dihapus.');
    }

    public function exportCsv()
    {
        $transaksis = Transaksi::with('pelanggan')->orderByDesc('tanggal_transaksi')->get();
        $fileName = 'transaksi-pendapatan-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Transaksi', 'No Faktur', 'Tanggal', 'Pelanggan', 'Metode Bayar', 'Status', 'Total Pendapatan']);
            foreach ($transaksis as $t) {
                fputcsv($file, [
                    $t->id_transaksi,
                    $t->no_faktur,
                    $t->tanggal_transaksi->format('Y-m-d H:i'),
                    $t->pelanggan->nama_pelanggan ?? '-',
                    $t->metode_pembayaran,
                    $t->status_pembayaran,
                    $t->total_pendapatan,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function terbilang($angka)
    {
        $angka = abs($angka);
        $baca = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if ($angka < 12) {
            return ' ' . $baca[$angka];
        } elseif ($angka < 20) {
            return $this->terbilang($angka - 10) . ' belas';
        } elseif ($angka < 100) {
            return $this->terbilang(intval($angka / 10)) . ' puluh' . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            return ' seratus' . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return $this->terbilang(intval($angka / 100)) . ' ratus' . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return ' seribu' . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return $this->terbilang(intval($angka / 1000)) . ' ribu' . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return $this->terbilang(intval($angka / 1000000)) . ' juta' . $this->terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            return $this->terbilang(intval($angka / 1000000000)) . ' milyar' . $this->terbilang(fmod($angka, 1000000000));
        }
        return '';
    }
}
