<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKeyToThemeSettingsTable extends Migration
{
    public function up()
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->string('key')->nullable()->after('id');
        });
    }

    public function down()
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn('key');
        });
    }
}