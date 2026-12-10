<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Siapa yang melakukan aktivitas (nama & role disimpan sebagai
            // snapshot supaya log tetap terbaca walau akun diubah/dihapus).
            $table->foreignId('user_id')->nullable()
                ->constrained()->nullOnDelete();
            $table->string('user_name', 120);
            $table->string('user_role', 20);

            // Apa yang dilakukan
            $table->string('action', 10);              // CREATE | UPDATE | DELETE
            $table->string('module', 30);              // Course | Participant | Enrollment
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('description');
            $table->json('changes')->nullable();       // daftar field yang berubah (UPDATE)

            $table->string('ip_address', 45)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index(['action', 'module']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
