<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailJurnalsTable extends Migration
{
    public function up()
    {
        Schema::create('detail_jurnals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurnal_id')->constrained('jurnals')->onDelete('cascade');
            $table->foreignId('akun_id')->constrained('akuns')->onDelete('restrict');
            $table->enum('posisi_dr_cr', ['D', 'K']);
            $table->decimal('nominal', 15, 2);
            $table->string('memo_baris')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_jurnals');
    }
}
