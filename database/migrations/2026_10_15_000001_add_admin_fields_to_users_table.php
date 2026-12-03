<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('id_admin', 20)->nullable()->unique()->after('id');
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->string('jabatan', 100)->default('Staff Akuntansi')->after('email');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['id_admin', 'username', 'jabatan']);
        });
    }
}
