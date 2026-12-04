<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixProductGalleriesForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Get the actual foreign key name
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'product_galleries' 
            AND COLUMN_NAME = 'product_id'
            AND TABLE_SCHEMA = DATABASE() 
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");
        
        // Drop the existing foreign key if it exists
        if (!empty($foreignKeys)) {
            Schema::table('product_galleries', function (Blueprint $table) use ($foreignKeys) {
                $table->dropForeign($foreignKeys[0]->CONSTRAINT_NAME);
            });
        }
        
        // Change product_id from int to bigint to match simple_products.id
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->change();
        });
        
        // Now add the foreign key constraint pointing to simple_products
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('simple_products')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->change();
        });
        
        Schema::table('product_galleries', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }
}