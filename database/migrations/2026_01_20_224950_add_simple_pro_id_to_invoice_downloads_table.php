<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            // Match the data type from similar fields (likely integer or varchar)
            // Looking at value '7' → probably foreign key / product variant ID
            $table->unsignedBigInteger('simple_pro_id')->nullable()->default(null)->after('variant_id');

            // Optional: add index if it's frequently queried
            // $table->index('simple_pro_id');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            $table->dropColumn('simple_pro_id');
        });
    }
};