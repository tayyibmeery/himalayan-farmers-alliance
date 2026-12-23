<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();       // full details (markdown/HTML)
            $table->string('image')->nullable();
            $table->string('sector')->nullable();           // Agriculture, Forestry, Livestock, Aquaculture, Value Chain
            $table->string('location')->nullable();
            $table->string('status_label')->nullable();     // Ongoing, Completed, Planned
            $table->string('client')->nullable();
            $table->string('partners')->nullable();
            $table->string('duration')->nullable();
            $table->decimal('budget', 14, 2)->nullable();
            $table->string('currency', 8)->nullable();
            $table->json('highlights')->nullable();         // array of strings
            $table->json('outcomes')->nullable();           // array of strings
            $table->json('gallery')->nullable();            // array of image paths
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('featured')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'order']);
            $table->index('sector');
            $table->index('featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
