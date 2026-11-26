<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->string('role', 20)->default('user')->after('password');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('institution')->nullable()->after('phone');
            $table->string('status', 20)->default('active')->after('institution');
            $table->timestamp('last_login_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn([
                'username', 'role', 'phone',
                'institution', 'status', 'last_login_at',
            ]);
        });
    }
};
