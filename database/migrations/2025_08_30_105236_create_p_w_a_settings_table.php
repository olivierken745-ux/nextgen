<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePWASettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('p_w_a_settings', function (Blueprint $table) {
            $table->id();
            $table->string('icon_48')->nullable(); // e.g., 'icon_48x48.png'
            $table->string('icon_72')->nullable(); // e.g., 'icon_72x72.png'
            $table->string('icon_96')->nullable(); // e.g., 'icon_96x96.png'
            $table->string('icon_128')->nullable(); // e.g., 'icon_128x128.png'
            $table->string('icon_144')->nullable(); // e.g., 'icon_144x144.png'
            $table->string('icon_192')->nullable(); // e.g., 'icon_192x192.png'
            $table->string('icon_256')->nullable(); // e.g., 'icon_256x256.png'
            $table->string('icon_512')->nullable(); // e.g., 'icon_512x512.png'
            $table->string('splash_640')->nullable(); // e.g., 'splash-640x1136.png'
            $table->string('splash_750')->nullable(); // e.g., 'splash-750x1334.png'
            $table->string('splash_828')->nullable(); // e.g., 'splash-828x1792.png'
            $table->string('splash_1125')->nullable(); // e.g., 'splash-1125x2436.png'
            $table->string('splash_1242')->nullable(); // e.g., 'splash-1242x2208.png'
            $table->string('splash_1536')->nullable(); // e.g., 'splash-1536x2048.png'
            $table->string('splash_1668')->nullable(); // e.g., 'splash-1668x2224.png'
            $table->string('splash_2338')->nullable(); // e.g., 'splash-1668x2388.png'
            $table->string('splash_2048')->nullable(); // e.g., 'splash-2048x2732.png'
            $table->string('shorticon_1')->nullable(); // e.g., 'cart_5fe1ccf7d7478.png'
            $table->string('shorticon_2')->nullable(); // e.g., 'wishlist_5fe1ccf7d86c9.png'
            $table->string('shorticon_3')->nullable(); // e.g., 'login_5fe1ccf7d95f4.png'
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
        Schema::dropIfExists('p_w_a_settings');
    }
}