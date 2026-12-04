<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->tinyInteger('manual_payment')->default(0)->after('created_at');
            // tinyInteger because the value in your insert is 0 or 1 (boolean-like)
            // If it's actually a string or something else in other cases, change to:
            // $table->string('manual_payment')->nullable()->default(null);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('manual_payment');
        });
    }
};