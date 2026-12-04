<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffilatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('affilates', function (Blueprint $table) {
            $table->id();
            $table->integer('code_limit')->nullable(); // e.g., 6
            $table->text('about_system')->nullable(); // e.g., HTML content
            $table->boolean('enable_affilate')->default(0); // e.g., 0
            $table->decimal('refer_amount', 8, 2)->nullable(); // e.g., 0.06
            $table->boolean('enable_purchase')->default(0); // e.g., 0
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affilates');
    }
}