<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('coupan_id')
                  ->nullable()
                  ->constrained('coupans')   // assumes you have coupons table with id
                  ->nullOnDelete();          // if coupon is deleted → set coupan_id to NULL
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['coupan_id']);
            $table->dropColumn('coupan_id');
        });
    }
};