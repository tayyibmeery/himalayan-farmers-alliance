<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform');              // facebook, youtube, whatsapp, twitter, instagram, linkedin, tiktok
            $table->string('label')->nullable();     // optional display name
            $table->string('url');                   // full URL or phone for WhatsApp
            $table->string('icon')->nullable();      // Font Awesome class e.g. fab fa-facebook-f
            $table->string('color', 20)->nullable(); // brand hex colour e.g. #1877f2
            $table->boolean('show_in_widget')->default(true);
            $table->integer('order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'order']);
            $table->index('show_in_widget');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
