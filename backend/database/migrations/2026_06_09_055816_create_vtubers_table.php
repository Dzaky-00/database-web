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
        Schema::create('vtubers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('agency')->default('Indie'); // Hololive, Nijisanji, Indie, dll
            $table->text('description')->nullable();
            $table->string('image_url')->nullable(); // Foto profil/model
            $table->string('youtube_channel_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->integer('subscriber_count')->nullable();
            $table->date('debut_date')->nullable();
            $table->boolean('is_active')->default(true); // Masih aktif atau sudah graduate
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vtubers');
    }
};
