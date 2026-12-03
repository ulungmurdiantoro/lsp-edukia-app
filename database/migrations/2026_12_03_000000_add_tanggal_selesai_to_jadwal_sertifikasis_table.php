<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_sertifikasis', function (Blueprint $table) {
            // tanggal_sertifikasi = tanggal mulai; null di sini berarti jadwal satu hari.
            $table->date('tanggal_selesai')->nullable()->after('tanggal_sertifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_sertifikasis', function (Blueprint $table) {
            $table->dropColumn('tanggal_selesai');
        });
    }
};
