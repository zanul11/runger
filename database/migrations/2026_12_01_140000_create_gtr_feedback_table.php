<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Survei pengalaman peserta setelah race (satu per registrasi), diisi lewat Runger App. */
    public function up(): void
    {
        Schema::create('gtr_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gtr_registration_id')->unique()->constrained('gtr_registrations')->cascadeOnDelete();
            $table->json('ratings'); // aspek => 1..5 (lihat GtrFeedback::ASPECTS)
            $table->unsignedTinyInteger('nps')->nullable(); // 0..10
            $table->string('again', 10)->nullable(); // yes | maybe | no
            $table->text('liked')->nullable();
            $table->text('suggestion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtr_feedback');
    }
};
