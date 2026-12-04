<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlatformToAuthLogTable extends Migration
{
    public function up()
    {
        Schema::table('auth_log', function (Blueprint $table) {
            $table->string('platform')->nullable()->after('ip_address');
            $table->string('browser')->nullable()->after('platform');
        });
    }

    public function down()
    {
        Schema::table('auth_log', function (Blueprint $table) {
            $table->dropColumn(['platform', 'browser']);
        });
    }
}