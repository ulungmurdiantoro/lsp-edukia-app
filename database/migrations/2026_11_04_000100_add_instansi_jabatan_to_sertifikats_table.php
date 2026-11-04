<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Instansi & jabatan penerima sertifikat — hanya untuk admin, tidak ditampilkan di halaman
 * publik. Diisi dari rekap peserta (sertifikat:import-instansi) dan sync CBT.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->string('instansi')->nullable()->after('gelar');
            $table->string('jabatan')->nullable()->after('instansi');
        });
    }

    public function down(): void
    {
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->dropColumn(['instansi', 'jabatan']);
        });
    }
};
