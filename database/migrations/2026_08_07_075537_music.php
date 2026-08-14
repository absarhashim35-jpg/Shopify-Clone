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
        Schema::create('music',function(Blueprint $table){
            $table-> id('music_id');
            $table->foreignId('artist_id')->constrained('artist','artist_id')->onDelete('cascade');
            $table->foreignId('album_id')->nullable()->constrained('album','album_id')->onDelete('cascade');
            $table->foreignId('genre_id')->constrained('genres','genre_id')->onDelete('cascade');
            $table->foreignId('language_id')->constrained('language','language_id')->onDelete('cascade');
            $table->foreignId('year_id')->constrained('years','year_id')->onDelete('cascade');
            $table->string('title');
            $table->string('thumbnail')->nullable();
            $table->string('music_file');
            $table->unsignedBigInteger('total_views')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('music');
    }
};
