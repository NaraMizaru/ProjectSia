<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePelanggansTable extends Migration
{
    public function up()
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan', 20)->unique();
            $table->string('nama_pelanggan', 150);
            $table->string('jenis_pelanggan', 60)->default('Pelanggan Retail');
            $table->decimal('plafon_piutang', 15, 2)->default(0);
            $table->integer('tempo_hari')->default(0);
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelanggans');
    }
}
