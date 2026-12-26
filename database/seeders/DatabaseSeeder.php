<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Barang;
use App\Models\DetailJurnal;
use App\Models\DetailTransaksi;
use App\Models\Jurnal;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'id_admin' => 'ADM-001',
                'name' => 'Budi Cahyono, S.Ak',
                'username' => 'admin_cahaya',
                'jabatan' => 'Kasir & Pembukuan',
                'password' => bcrypt('password'),
            ]
        );

        // 1. Kategori Produk
        $kategorisData = [
            ['kode_kategori' => 'KAT-01', 'nama_kategori' => 'Semen & Pasir', 'deskripsi' => 'Semen Portland, mortar instan, pasir cor, dan bata ringan'],
            ['kode_kategori' => 'KAT-02', 'nama_kategori' => 'Besi & Baja', 'deskripsi' => 'Besi beton ulir/polos, baja ringan kanal C, reng, dan spandek'],
            ['kode_kategori' => 'KAT-03', 'nama_kategori' => 'Cat & Pelapis', 'deskripsi' => 'Cat tembok eksterior/interior, pelapis anti bocor, dan plamir'],
            ['kode_kategori' => 'KAT-04', 'nama_kategori' => 'Kayu & Balok', 'deskripsi' => 'Kayu kaso meranti, balok, triplek, dan material bekisting'],
            ['kode_kategori' => 'KAT-05', 'nama_kategori' => 'Pipa & Sanitasi', 'deskripsi' => 'Pipa PVC, aksesoris fitting, kran air, dan perlengkapan sanitair'],
        ];

        $kategoris = [];
        foreach ($kategorisData as $k) {
            $kategoris[$k['nama_kategori']] = Kategori::updateOrCreate(
                ['kode_kategori' => $k['kode_kategori']],
                $k
            );
        }

        // 2. Data Barang
        $barangsData = [
            ['id_barang' => 'BRG-001', 'kategori' => 'Semen & Pasir', 'nama_barang' => 'Semen Tiga Roda 50kg', 'spesifikasi' => 'Portland Composite Cement (PCC) SNI 15-7064-2004', 'satuan' => 'Sak', 'harga_jual' => 72500, 'stok' => 145, 'stok_minimum' => 30],
            ['id_barang' => 'BRG-002', 'kategori' => 'Besi & Baja', 'nama_barang' => 'Besi Beton Ulir 10mm SNI', 'spesifikasi' => 'Panjang 12 Meter Toleransi Penuh (BjTS 420B)', 'satuan' => 'Btg', 'harga_jual' => 88000, 'stok' => 18, 'stok_minimum' => 25],
            ['id_barang' => 'BRG-003', 'kategori' => 'Cat & Pelapis', 'nama_barang' => 'Cat Tembok Dulux Weathershield 20L', 'spesifikasi' => 'Warna Brilliant White (Exterior Paint Weatherproof)', 'satuan' => 'Pail', 'harga_jual' => 1450000, 'stok' => 42, 'stok_minimum' => 10],
            ['id_barang' => 'BRG-004', 'kategori' => 'Kayu & Balok', 'nama_barang' => 'Kayu Kaso Meranti 5x7 (4m)', 'spesifikasi' => 'Ikatan Isi 4 Batang, Kering Oven Kelas II', 'satuan' => 'Ikat', 'harga_jual' => 95000, 'stok' => 35, 'stok_minimum' => 20],
            ['id_barang' => 'BRG-005', 'kategori' => 'Pipa & Sanitasi', 'nama_barang' => 'Pipa PVC Wavin AW 3 inch', 'spesifikasi' => 'Panjang 4 Meter Standar Saluran Air Bersih Bertekanan', 'satuan' => 'Btg', 'harga_jual' => 112000, 'stok' => 88, 'stok_minimum' => 20],
            ['id_barang' => 'BRG-006', 'kategori' => 'Semen & Pasir', 'nama_barang' => 'Bata Ringan Hebel Standar 10cm', 'spesifikasi' => 'Ukuran 60 x 20 x 10 cm, Presisi Grade A per Kubik', 'satuan' => 'M³', 'harga_jual' => 640000, 'stok' => 520, 'stok_minimum' => 50],
            ['id_barang' => 'BRG-007', 'kategori' => 'Semen & Pasir', 'nama_barang' => 'Pasir Cor Muntilan per Truk', 'spesifikasi' => 'Muatan Dump Truk Indeks 7 M³ Kualitas Bebas Lumpur', 'satuan' => 'Truk', 'harga_jual' => 1850000, 'stok' => 12, 'stok_minimum' => 5],
        ];

        $barangs = [];
        foreach ($barangsData as $b) {
            $katId = $kategoris[$b['kategori']]->id;
            unset($b['kategori']);
            $b['kategori_id'] = $katId;
            $barangs[$b['id_barang']] = Barang::updateOrCreate(
                ['id_barang' => $b['id_barang']],
                $b
            );
        }

        // 3. Data Pelanggan
        $pelanggansData = [
            ['id_pelanggan' => 'PLG-001', 'nama_pelanggan' => 'CV Mandiri Perkasa', 'jenis_pelanggan' => 'Kontraktor Proyek', 'plafon_piutang' => 150000000, 'tempo_hari' => 30, 'alamat' => 'Jl. Magelang Km 7.5 No. 12, Mlati, Sleman, D.I. Yogyakarta 55285', 'telepon' => '0812-8877-6655'],
            ['id_pelanggan' => 'PLG-002', 'nama_pelanggan' => 'Bpk. Hendra Gunawan', 'jenis_pelanggan' => 'Pelanggan Retail', 'plafon_piutang' => 0, 'tempo_hari' => 0, 'alamat' => 'Perumahan Graha Candi Pratama Blok C-14, Candisari, Semarang', 'telepon' => '0813-2244-9988'],
            ['id_pelanggan' => 'PLG-003', 'nama_pelanggan' => 'PT Graha Sentosa Niaga', 'jenis_pelanggan' => 'Pengembang Properti', 'plafon_piutang' => 500000000, 'tempo_hari' => 30, 'alamat' => 'Jl. Brigjen Katamso No. 88, Mergangsan, Kota Yogyakarta 55152', 'telepon' => '0821-3355-7799'],
            ['id_pelanggan' => 'PLG-004', 'nama_pelanggan' => 'Toko Berkah Jaya (Sub-Agen)', 'jenis_pelanggan' => 'Sub-Distributor', 'plafon_piutang' => 100000000, 'tempo_hari' => 30, 'alamat' => 'Jl. Wonosari Km 10, Sitimulyo, Piyungan, Bantul, D.I. Yogyakarta', 'telepon' => '0857-4411-2233'],
            ['id_pelanggan' => 'PLG-005', 'nama_pelanggan' => 'Ibu Rina Wulandari', 'jenis_pelanggan' => 'Renovasi Pribadi', 'plafon_piutang' => 0, 'tempo_hari' => 0, 'alamat' => 'Jl. Kaliurang Km 9.2, Sardonoharjo, Ngaglik, Sleman 55581', 'telepon' => '0878-9900-1122'],
            ['id_pelanggan' => 'PLG-006', 'nama_pelanggan' => 'Bpk. Agus Santoso (Pemborong)', 'jenis_pelanggan' => 'Mandor / Pemborong', 'plafon_piutang' => 50000000, 'tempo_hari' => 14, 'alamat' => 'Villa Asri Tahap 1 Kav. 12, Condongcatur, Depok, Sleman', 'telepon' => '0811-9876-5432'],
            ['id_pelanggan' => 'PLG-007', 'nama_pelanggan' => 'CV Surya Beton Konstruksi', 'jenis_pelanggan' => 'Kontraktor Sipil', 'plafon_piutang' => 300000000, 'tempo_hari' => 30, 'alamat' => 'Kawasan Industri Candi Blok B No. 5, Ngaliyan, Semarang Barat', 'telepon' => '0815-6677-8899'],
        ];

        $pelanggans = [];
        foreach ($pelanggansData as $p) {
            $pelanggans[$p['id_pelanggan']] = Pelanggan::updateOrCreate(
                ['id_pelanggan' => $p['id_pelanggan']],
                $p
            );
        }

        // 4. Daftar Akun (Chart of Accounts)
        $akunsData = [
            ['kode_akun' => '1-1110', 'nama_akun' => 'Kas Toko', 'kategori_akun' => 'Aset Lancar', 'saldo_normal' => 'Debit', 'keterangan' => 'Kasir Utama Toko Bangunan (Penerimaan Tunai Harian)'],
            ['kode_akun' => '1-1120', 'nama_akun' => 'Kas Kecil', 'kategori_akun' => 'Aset Lancar', 'saldo_normal' => 'Debit', 'keterangan' => 'Petty Cash Operasional Pengiriman & Logistik Harian'],
            ['kode_akun' => '1-1130', 'nama_akun' => 'Bank BCA - Rekening Giro Penerimaan', 'kategori_akun' => 'Aset Lancar', 'saldo_normal' => 'Debit', 'keterangan' => 'No. Rek: 0293-881-229 a.n Toko Cahaya Bangunan'],
            ['kode_akun' => '1-1140', 'nama_akun' => 'Bank Mandiri - Rekening Operasional', 'kategori_akun' => 'Aset Lancar', 'saldo_normal' => 'Debit', 'keterangan' => 'No. Rek: 137-00-9812-441 a.n Toko Cahaya Bangunan'],
            ['kode_akun' => '1-1150', 'nama_akun' => 'Bank BRI - Rekening Transfer', 'kategori_akun' => 'Aset Lancar', 'saldo_normal' => 'Debit', 'keterangan' => 'No. Rek: 0021-01-004512-30-9 a.n Toko Cahaya Bangunan'],
            ['kode_akun' => '1-1200', 'nama_akun' => 'Piutang Usaha', 'kategori_akun' => 'Piutang Usaha', 'saldo_normal' => 'Debit', 'keterangan' => 'Kontraktor & Pelanggan Proyek Konstruksi (Faktur Termin)'],
            ['kode_akun' => '1-1300', 'nama_akun' => 'Persediaan Material Bangunan', 'kategori_akun' => 'Persediaan', 'saldo_normal' => 'Debit', 'keterangan' => 'Nilai Valuasi Fisik Stok Gudang Bahan Bangunan'],
            ['kode_akun' => '4-1100', 'nama_akun' => 'Pendapatan Penjualan Semen & Mortar', 'kategori_akun' => 'Pendapatan Usaha', 'saldo_normal' => 'Kredit', 'keterangan' => 'Penjualan Semen Gresik, Tiga Roda, dan Mortar Instan'],
            ['kode_akun' => '4-1200', 'nama_akun' => 'Pendapatan Penjualan Besi Beton & Baja Ringan', 'kategori_akun' => 'Pendapatan Usaha', 'saldo_normal' => 'Kredit', 'keterangan' => 'Penjualan Besi Ulir, Polos, Wiremesh, Kanal C, Reng & Spandek'],
            ['kode_akun' => '4-1300', 'nama_akun' => 'Pendapatan Penjualan Bata Ringan, Pasir & Batu', 'kategori_akun' => 'Pendapatan Usaha', 'saldo_normal' => 'Kredit', 'keterangan' => 'Penjualan Hebel Bata Ringan, Pasir Cor, Pasir Pasang & Split'],
            ['kode_akun' => '4-1400', 'nama_akun' => 'Pendapatan Penjualan Pipa PVC & Sanitair', 'kategori_akun' => 'Pendapatan Usaha', 'saldo_normal' => 'Kredit', 'keterangan' => 'Penjualan Pipa Wavin, Rucika, Fitting, Closet, Kran & Tangki Air'],
            ['kode_akun' => '4-1500', 'nama_akun' => 'Pendapatan Penjualan Keramik, Cat & Finishing', 'kategori_akun' => 'Pendapatan Usaha', 'saldo_normal' => 'Kredit', 'keterangan' => 'Penjualan Granit Tile, Keramik Dinding, Cat Tembok Dulux & Avian'],
            ['kode_akun' => '4-2100', 'nama_akun' => 'Pendapatan Jasa Pengiriman & Ongkos Truk', 'kategori_akun' => 'Pendapatan Lain-lain', 'saldo_normal' => 'Kredit', 'keterangan' => 'Ongkos Kirim Armada Truk Engkel & Colt Diesel ke Lokasi Proyek'],
        ];

        $akuns = [];
        foreach ($akunsData as $a) {
            $akuns[$a['kode_akun']] = Akun::updateOrCreate(
                ['kode_akun' => $a['kode_akun']],
                $a
            );
        }

        // 5. Sample Transaksi Pendapatan + Detail + Jurnal
        $sampleTransaksis = [
            [
                'id_transaksi' => 'TRX-2026-0892',
                'no_faktur' => 'INV-CB-2026-0892',
                'tanggal_transaksi' => '2026-11-04 10:15:00',
                'pelanggan_id' => $pelanggans['PLG-001']->id,
                'metode_pembayaran' => 'Bank BCA',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Proyek Ruko Magelang, dikirim armada truk engkel CB-02.',
                'items' => [
                    ['barang' => $barangs['BRG-001'], 'jumlah' => 40],
                    ['barang' => $barangs['BRG-002'], 'jumlah' => 25],
                    ['barang' => $barangs['BRG-006'], 'jumlah' => 6],
                ],
                'id_jurnal' => 'JRN-2026-1107',
                'akun_debit' => '1-1130',
                'akun_kredit' => '4-1100',
            ],
            [
                'id_transaksi' => 'TRX-2026-0891',
                'no_faktur' => 'INV-CB-2026-0891',
                'tanggal_transaksi' => '2026-11-03 14:20:00',
                'pelanggan_id' => $pelanggans['PLG-001']->id,
                'metode_pembayaran' => 'Bank BCA',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Kontraktor Perumahan Graha 2',
                'items' => [
                    ['barang' => $barangs['BRG-001'], 'jumlah' => 120],
                    ['barang' => $barangs['BRG-002'], 'jumlah' => 15],
                ],
                'id_jurnal' => 'JRN-2026-1106',
                'akun_debit' => '1-1130',
                'akun_kredit' => '4-1100',
            ],
            [
                'id_transaksi' => 'TRX-2026-0890',
                'no_faktur' => 'INV-CB-2026-0890',
                'tanggal_transaksi' => '2026-11-03 13:45:00',
                'pelanggan_id' => $pelanggans['PLG-002']->id,
                'metode_pembayaran' => 'Tunai / Kas',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Ambil di toko (Kasir 1)',
                'items' => [
                    ['barang' => $barangs['BRG-003'], 'jumlah' => 2],
                    ['barang' => $barangs['BRG-004'], 'jumlah' => 3],
                ],
                'id_jurnal' => 'JRN-2026-1105',
                'akun_debit' => '1-1110',
                'akun_kredit' => '4-1500',
            ],
            [
                'id_transaksi' => 'TRX-2026-0889',
                'no_faktur' => 'INV-CB-2026-0889',
                'tanggal_transaksi' => '2026-11-03 11:10:00',
                'pelanggan_id' => $pelanggans['PLG-003']->id,
                'metode_pembayaran' => 'Bank Mandiri',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Proyek Ruko Sentral Niaga',
                'items' => [
                    ['barang' => $barangs['BRG-002'], 'jumlah' => 150],
                    ['barang' => $barangs['BRG-006'], 'jumlah' => 20],
                ],
                'id_jurnal' => 'JRN-2026-1104',
                'akun_debit' => '1-1140',
                'akun_kredit' => '4-1200',
            ],
            [
                'id_transaksi' => 'TRX-2026-0888',
                'no_faktur' => 'INV-CB-2026-0888',
                'tanggal_transaksi' => '2026-11-03 09:30:00',
                'pelanggan_id' => $pelanggans['PLG-004']->id,
                'metode_pembayaran' => 'Bank BCA',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Sub-Agen Material Kecamatan',
                'items' => [
                    ['barang' => $barangs['BRG-005'], 'jumlah' => 40],
                    ['barang' => $barangs['BRG-001'], 'jumlah' => 60],
                ],
                'id_jurnal' => 'JRN-2026-1103',
                'akun_debit' => '1-1130',
                'akun_kredit' => '4-1400',
            ],
            [
                'id_transaksi' => 'TRX-2026-0887',
                'no_faktur' => 'INV-CB-2026-0887',
                'tanggal_transaksi' => '2026-11-02 15:30:00',
                'pelanggan_id' => $pelanggans['PLG-005']->id,
                'metode_pembayaran' => 'Tunai / Kas',
                'status_pembayaran' => 'Lunas',
                'catatan_pengiriman' => 'Pelanggan Retail Langsung',
                'items' => [
                    ['barang' => $barangs['BRG-001'], 'jumlah' => 20],
                ],
                'id_jurnal' => 'JRN-2026-1102',
                'akun_debit' => '1-1110',
                'akun_kredit' => '4-1100',
            ],
            [
                'id_transaksi' => 'TRX-2026-0886',
                'no_faktur' => 'INV-CB-2026-0886',
                'tanggal_transaksi' => '2026-11-01 08:10:00',
                'pelanggan_id' => $pelanggans['PLG-006']->id,
                'metode_pembayaran' => 'Piutang / 14H',
                'status_pembayaran' => 'Piutang / Tempo',
                'catatan_pengiriman' => 'Proyek Villa Asri Tahap 1',
                'items' => [
                    ['barang' => $barangs['BRG-004'], 'jumlah' => 60],
                    ['barang' => $barangs['BRG-007'], 'jumlah' => 2],
                ],
                'id_jurnal' => 'JRN-2026-1101',
                'akun_debit' => '1-1200',
                'akun_kredit' => '4-1300',
            ],
        ];

        foreach ($sampleTransaksis as $trxData) {
            if (Transaksi::where('id_transaksi', $trxData['id_transaksi'])->exists()) {
                continue;
            }

            $subtotal = 0;
            foreach ($trxData['items'] as $item) {
                $subtotal += $item['barang']->harga_jual * $item['jumlah'];
            }

            $trx = Transaksi::create([
                'id_transaksi' => $trxData['id_transaksi'],
                'no_faktur' => $trxData['no_faktur'],
                'tanggal_transaksi' => $trxData['tanggal_transaksi'],
                'pelanggan_id' => $trxData['pelanggan_id'],
                'user_id' => $admin->id,
                'metode_pembayaran' => $trxData['metode_pembayaran'],
                'status_pembayaran' => $trxData['status_pembayaran'],
                'catatan_pengiriman' => $trxData['catatan_pengiriman'],
                'subtotal' => $subtotal,
                'potongan_diskon' => 0,
                'ongkos_kirim' => 0,
                'total_pendapatan' => $subtotal,
            ]);

            foreach ($trxData['items'] as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'barang_id' => $item['barang']->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['barang']->harga_jual,
                    'subtotal' => $item['barang']->harga_jual * $item['jumlah'],
                ]);
            }

            $pelangganNama = Pelanggan::find($trxData['pelanggan_id'])->nama_pelanggan;
            $jurnal = Jurnal::create([
                'id_jurnal' => $trxData['id_jurnal'],
                'no_referensi' => $trx->id_transaksi,
                'tanggal_jurnal' => $trx->tanggal_transaksi,
                'keterangan' => "Penjualan Material ({$trx->metode_pembayaran}) - {$pelangganNama} [{$trx->no_faktur}]",
                'total_debit' => $subtotal,
                'total_kredit' => $subtotal,
                'status_posting' => 'POSTED',
                'user_id' => $admin->id,
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $akuns[$trxData['akun_debit']]->id,
                'posisi_dr_cr' => 'D',
                'nominal' => $subtotal,
                'memo_baris' => "Penerimaan {$trx->metode_pembayaran} atas faktur {$trx->no_faktur}",
            ]);

            DetailJurnal::create([
                'jurnal_id' => $jurnal->id,
                'akun_id' => $akuns[$trxData['akun_kredit']]->id,
                'posisi_dr_cr' => 'K',
                'nominal' => $subtotal,
                'memo_baris' => "Pengakuan pendapatan penjualan material {$trx->no_faktur}",
            ]);
        }
    }
}
