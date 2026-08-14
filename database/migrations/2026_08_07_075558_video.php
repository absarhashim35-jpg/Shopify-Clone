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
        Schema::create('video',function(Blueprint $table){
            $table->id('video_id');
            $table->foreignId('artist_id')->constrained('artist','artist_id')->onDelete('cascade');
            $table->foreignId('album_id')->nullable()->constrained('album','album_id')->onDelete('cascade');
            $table->foreignId('genre_id')->constrained('genres','genre_id')->onDelete('cascade');
            $table->foreignId('language_id')->constrained('language','language_id')->onDelete('cascade');
            $table->foreignId('year_id')->constrained('years','year_id')->onDelete('cascade');
            $table->string('title');
            $table->string('thumnail_video')->nullable();
            $table->string('video_file');
            $table->string('description')->nullable();
            $table->unsignedBigInteger('total_view')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
