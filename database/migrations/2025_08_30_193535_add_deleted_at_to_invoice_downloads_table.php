<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToInvoiceDownloadsTable extends Migration
{
    public function up()
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            $table->softDeletes()->after('id'); // Adds deleted_at column
        });
    }

    public function down()
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            $table->dropSoftDeletes(); // Drops deleted_at column
        });
    }
}
