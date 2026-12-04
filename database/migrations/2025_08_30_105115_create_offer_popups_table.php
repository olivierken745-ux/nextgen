<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferPopupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_popups', function (Blueprint $table) {
            $table->id();
            $table->boolean('enable_popup')->default(1); // e.g., 1
            $table->string('image')->nullable(); // e.g., 'default.jpg'
            $table->json('heading')->nullable(); // e.g., '{"en":"Your heading text !"}'
            $table->string('heading_color')->nullable(); // e.g., '#4c67f0'
            $table->json('subheading')->nullable(); // e.g., '{"en":"Your subheading text !"}'
            $table->string('subheading_color')->nullable(); // e.g., '#000000'
            $table->json('description')->nullable(); // e.g., '{"en":"Some description here !!!"}'
            $table->string('description_text_color')->nullable(); // e.g., '#000000'
            $table->boolean('enable_button')->default(1); // e.g., 1
            $table->json('button_text')->nullable(); // e.g., '{"en":"Button Text !"}'
            $table->string('button_link')->nullable(); // e.g., '#'
            $table->string('button_text_color')->nullable(); // e.g., '#ffffff'
            $table->string('button_color')->nullable(); // e.g., '#0f37ff'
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
        Schema::dropIfExists('offer_popups');
    }
}