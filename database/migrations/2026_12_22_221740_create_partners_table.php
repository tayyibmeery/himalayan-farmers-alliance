<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();             // optional
            $table->string('logo')->nullable();                        // REQUIRED — path to logo image
            $table->string('website')->nullable();         // optional URL
            $table->string('description')->nullable();     // optional short text
            $table->integer('order')->default(0);          // optional sort order
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
