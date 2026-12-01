<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Foto race dari folder Google Drive (tanpa salin file ke server) + hasil OCR BIB. */
    public function up(): void
    {
        Schema::table('gtr_photos', function (Blueprint $table) {
            $table->string('path')->nullable()->change();
            $table->string('drive_id')->nullable()->unique()->after('path');
            $table->string('name')->nullable()->after('drive_id');
            $table->json('ocr_bibs')->nullable()->after('bibs');   // BIB terbaca OCR (bibs = hasil akhir, bisa dikoreksi admin)
        });
    }

    public function down(): void
    {
        Schema::table('gtr_photos', function (Blueprint $table) {
            $table->dropUnique(['drive_id']);
            $table->dropColumn(['drive_id', 'name', 'ocr_bibs']);
        });
    }
};
