<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksisTable extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('id_transaksi', 30)->unique();
            $table->string('no_faktur', 40)->unique();
            $table->dateTime('tanggal_transaksi');
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('metode_pembayaran', 40)->default('Tunai / Kas');
            $table->string('status_pembayaran', 30)->default('Lunas');
            $table->text('catatan_pengiriman')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('potongan_diskon', 15, 2)->default(0);
            $table->decimal('ongkos_kirim', 15, 2)->default(0);
            $table->decimal('total_pendapatan', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
}
