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
        Schema::create('mangas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_japanese')->nullable();
            $table->text('synopsis')->nullable();
            $table->string('image_url')->nullable();
            $table->string('status')->default('Publishing'); // Finished, Publishing, On Hiatus
            $table->decimal('score', 4, 2)->nullable();
            $table->integer('chapters')->nullable();
            $table->string('author')->nullable();
            $table->date('published_from')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mangas');
    }
};
