<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Path file pada disk "public" (atau "assets/..." untuk data seeder)
            $table->string('cover_path')->nullable()->after('description');
            $table->string('icon_path')->nullable()->after('cover_path');
            $table->string('video_path')->nullable()->after('icon_path');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['cover_path', 'icon_path', 'video_path']);
        });
    }
};
