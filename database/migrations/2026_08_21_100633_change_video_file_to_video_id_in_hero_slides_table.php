<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            if (Schema::hasColumn('hero_slides', 'video_file')) {
                $table->dropColumn('video_file');
            }
            $table->foreignId('video_id')->nullable()->after('image')
                ->constrained('video', 'video_id')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropForeign(['video_id']);
            $table->dropColumn('video_id');
        });
    }
};