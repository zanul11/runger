<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Pengajuan koreksi hasil dari peserta (Runger App) — ditinjau admin, jawabannya tampil di app. */
    public function up(): void
    {
        Schema::create('gtr_result_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gtr_registration_id')->constrained('gtr_registrations')->cascadeOnDelete();
            $table->string('type', 10); // time | status | name | other
            $table->text('message');
            $table->string('evidence_url')->nullable();
            $table->string('attachment')->nullable(); // screenshot (disk public)
            $table->string('status', 10)->default('pending'); // pending | resolved | rejected
            $table->text('admin_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtr_result_requests');
    }
};
