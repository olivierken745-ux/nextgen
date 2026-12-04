<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSimpleProIdToWishlistsTable extends Migration
{
    public function up()
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->unsignedBigInteger('simple_pro_id')->nullable()->after('user_id');
            $table->foreign('simple_pro_id')->references('id')->on('simple_products')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropForeign(['simple_pro_id']);
            $table->dropColumn('simple_pro_id');
        });
    }
}