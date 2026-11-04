<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Nama skema di App\Support\Skemas disesuaikan dengan dokumen "Perubahan Persyaratan
 * Sertifikasi 15 Skema (Revisi)". Kolom jadwal_sertifikasis.skema menyimpan nama skema
 * sebagai teks, jadi nama lama diganti agar jadwal tetap tertaut ke halaman skema.
 */
return new class extends Migration
{
    /** nama baru => nama lama */
    private const PETA = [
        'Laboratory Quality System Officer — ISO/IEC 17025' => 'Laboratory Quality System Officer ISO/IEC 17025 / Petugas Sistem Mutu Laboratorium ISO/IEC 17025',
        'Food Safety Management Officer' => 'Food Safety Management Officer / Petugas Sistem Keamanan Pangan',
        'GLP Laboratory Technician' => 'GLP Laboratory Officer / Petugas Laboratorium Berbasis GLP',
        'Laboratory HSE Officer' => 'Laboratory HSE Officer / Petugas K3L Laboratorium',
        'Laboratory Operations Officer (Pranata Laboratorium)' => 'Laboratory Operations Officer / Pranata Laboratorium',
        'QC Laboratory Analyst' => 'QC Laboratory Officer / Petugas QC Laboratorium',
    ];

    public function up(): void
    {
        foreach (self::PETA as $baru => $lama) {
            DB::table('jadwal_sertifikasis')->where('skema', $lama)->update(['skema' => $baru]);
        }
    }

    public function down(): void
    {
        foreach (self::PETA as $baru => $lama) {
            DB::table('jadwal_sertifikasis')->where('skema', $baru)->update(['skema' => $lama]);
        }
    }
};
