<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add as decimal(8,2) or whatever matches your usage (0.00)
            $table->decimal('gift_charge', 8, 2)->default(0.00)->nullable()->after('handlingcharge');
            // Or if it's always integer: $table->integer('gift_charge')->default(0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('gift_charge');
        });
    }
};