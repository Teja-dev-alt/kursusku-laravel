<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aman dijalankan ulang jika tabel versi lama sempat dibuat
        Schema::dropIfExists('activity_logs');

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Siapa (nullable: visitor publik / akun sudah dihapus)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name', 120);            // salinan nama saat kejadian
            $table->string('user_role', 20)->nullable();

            // Apa
            $table->string('action', 30)->index();       // CREATE, UPDATE, DELETE, LOGIN, ...
            $table->string('module', 40)->index();       // Course, Participant, Enrollment, User, Auth
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('description', 255);
            $table->json('properties')->nullable();      // data lama / baru (detail perubahan)

            // Dari mana & kapan
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
