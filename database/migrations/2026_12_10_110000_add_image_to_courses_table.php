<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('courses', 'image')) {
            return;
        }

        Schema::table('courses', function (Blueprint $table) {
            // Path foto di storage/app/public/courses (null = gambar default)
            $table->string('image')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('courses', 'image')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
