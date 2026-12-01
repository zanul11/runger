<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Laporan foto dari peserta: "Ini saya" (claim: tambahkan BIB ke foto) dan
     * "Bukan saya" (not_me: hapus BIB dari foto). Diproses admin di panel Foto Race.
     */
    public function up(): void
    {
        Schema::create('gtr_photo_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gtr_photo_id')->constrained('gtr_photos')->cascadeOnDelete();
            $table->string('bib', 10);
            $table->string('type', 10); // claim | not_me
            $table->string('source', 10)->default('web'); // web | app (login Runger App)
            $table->string('status', 10)->default('pending'); // pending | approved | rejected
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['gtr_photo_id', 'bib', 'type']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtr_photo_reports');
    }
};
