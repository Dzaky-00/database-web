<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_japanese')->nullable();
            $table->text('synopsis')->nullable();
            $table->string('image_url')->nullable(); // URL gambar cover
            $table->string('status')->default('Currently Airing'); // Finished, Airing, Not Yet Aired
            $table->decimal('score', 4, 2)->nullable(); // Misal: 8.50
            $table->integer('episodes')->nullable();
            $table->string('studio')->nullable();
            $table->date('aired_from')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animes');
    }
};
