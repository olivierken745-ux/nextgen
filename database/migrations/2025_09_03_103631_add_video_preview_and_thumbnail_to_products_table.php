<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVideoPreviewAndThumbnailToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('video_preview')->nullable()->after('vender_price'); // For iframe or video URL
            $table->string('video_thumbnail')->nullable()->after('video_preview'); // For thumbnail file name
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['video_preview', 'video_thumbnail']);
        });
    }
}