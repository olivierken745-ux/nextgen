<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentToFootersTable extends Migration
{
    public function up()
    {
        Schema::table('footers', function (Blueprint $table) {
            $table->text('content')->nullable()->after('id');
        });
    }

    public function down()
    {
        Schema::table('footers', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
}