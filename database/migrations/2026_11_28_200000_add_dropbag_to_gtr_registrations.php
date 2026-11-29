<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop bag race day (GTR Crew → Drop Bag): role dropbag + nomor drop bag per peserta,
     * kapan & oleh siapa dititipkan, dan kapan diambil kembali setelah finish.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'marshal', 'racepack', 'panitia', 'bendahara', 'dropbag'])->default('admin')->change();
        });

        Schema::table('gtr_registrations', function (Blueprint $table) {
            $table->string('dropbag_number', 20)->nullable()->after('racepack_picked_by');
            $table->timestamp('dropbag_at')->nullable()->after('dropbag_number');
            $table->foreignId('dropbag_by')->nullable()->after('dropbag_at')->constrained('users')->nullOnDelete();
            $table->timestamp('dropbag_returned_at')->nullable()->after('dropbag_by');
            $table->foreignId('dropbag_returned_by')->nullable()->after('dropbag_returned_at')->constrained('users')->nullOnDelete();
            $table->index('dropbag_number');
        });
    }

    public function down(): void
    {
        Schema::table('gtr_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dropbag_by');
            $table->dropConstrainedForeignId('dropbag_returned_by');
            $table->dropIndex(['dropbag_number']);
            $table->dropColumn(['dropbag_number', 'dropbag_at', 'dropbag_returned_at']);
        });

        $ids = DB::table('users')->where('role', 'dropbag')->pluck('id');
        DB::table('personal_access_tokens')->where('tokenable_type', 'App\\Models\\User')->whereIn('tokenable_id', $ids)->delete();
        DB::table('users')->whereIn('id', $ids)->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'marshal', 'racepack', 'panitia', 'bendahara'])->default('admin')->change();
        });
    }
};
