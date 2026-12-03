<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JadwalSertifikasi extends Model
{
    /** Metode pelaksanaan uji kompetensi: nilai kolom => label tampilan. */
    public const METODE = [
        'online' => 'Online',
        'offline' => 'Offline',
    ];

    protected $fillable = [
        'skema',
        'bidang',
        'tanggal_sertifikasi',
        'tanggal_selesai',
        'metode',
        'tampil',
    ];

    protected $casts = [
        'tanggal_sertifikasi' => 'date',
        'tanggal_selesai' => 'date',
        'tampil' => 'boolean',
    ];

    /** Ekspresi SQL hari terakhir jadwal — untuk memisahkan jadwal yang sudah lewat. */
    public const SQL_HARI_TERAKHIR = 'COALESCE(tanggal_selesai, tanggal_sertifikasi)';

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }

    /** Hari terakhir pelaksanaan: tanggal selesai, atau tanggal mulai untuk jadwal satu hari. */
    public function getHariTerakhirAttribute(): CarbonInterface
    {
        return $this->tanggal_selesai ?? $this->tanggal_sertifikasi;
    }

    /** Jadwal dianggap selesai setelah hari terakhirnya lewat, bukan sejak hari pertama. */
    public function getSudahLewatAttribute(): bool
    {
        return $this->hari_terakhir->lt(now()->startOfDay());
    }

    /**
     * Rentang tanggal untuk tampilan: "10 Des 2026", "10 – 12 Des 2026",
     * "28 Nov – 02 Des 2026", atau "30 Des 2026 – 02 Jan 2027".
     */
    public function getRentangTanggalAttribute(): string
    {
        $mulai = $this->tanggal_sertifikasi;
        $selesai = $this->tanggal_selesai;

        if (! $selesai || $selesai->isSameDay($mulai)) {
            return $mulai->translatedFormat('d M Y');
        }

        $formatMulai = match (true) {
            $mulai->isSameMonth($selesai) => 'd',
            $mulai->isSameYear($selesai) => 'd M',
            default => 'd M Y',
        };

        return $mulai->translatedFormat($formatMulai).' – '.$selesai->translatedFormat('d M Y');
    }
}
