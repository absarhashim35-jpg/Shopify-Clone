<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('video_file')->nullable()->after('image');
        });
    }

    public function down()
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn('video_file');
        });
    }
};