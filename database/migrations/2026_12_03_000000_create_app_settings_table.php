<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAppSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name', 50)->default('KasApp');
            $table->string('sidebar_color', 7)->default('#212529');
            $table->string('font_accent', 50)->default('System Default');
            $table->timestamps();
        });

        DB::table('app_settings')->insert([
            'app_name' => 'KasApp',
            'sidebar_color' => '#212529',
            'font_accent' => 'System Default',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_settings');
    }
}
