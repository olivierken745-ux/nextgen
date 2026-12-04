<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_settings', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no')->nullable(); // Phone number field
            $table->string('position')->nullable(); // e.g., 'right'
            $table->string('size')->nullable();     // e.g., '60px'
            $table->string('headerTitle')->nullable(); // e.g., 'Chat with us'
            $table->text('popupMessage')->nullable(); // e.g., 'Hey there ! how can we help you?'
            $table->string('headerColor')->nullable(); // e.g., '#128C7E'
            $table->boolean('status')->default(1); // e.g., 1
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
        Schema::dropIfExists('whatsapp_settings');
    }
}