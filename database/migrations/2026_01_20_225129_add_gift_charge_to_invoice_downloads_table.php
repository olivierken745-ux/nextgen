<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            $table->decimal('gift_charge', 8, 2)
                  ->default(0.00)
                  ->nullable()
                  ->after('handlingcharge');   // keep same order as in insert
        });
    }

    public function down(): void
    {
        Schema::table('invoice_downloads', function (Blueprint $table) {
            $table->dropColumn('gift_charge');
        });
    }
};