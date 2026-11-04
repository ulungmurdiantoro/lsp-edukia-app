<?php

namespace App\Exports;

use App\Models\Sertifikat;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export daftar penerima sertifikat dari tombol "Export Excel" di admin, mengikuti query
 * tabel yang sedang aktif (pencarian, filter, urutan) atau baris yang dipilih.
 *
 * Judul kolom register (Nama Lengkap, No Skema, No Sertifikat, No SK, Nama Gelar, Tanggal
 * Rilis, Tanggal_Berakhir, Lisensi) sama dengan App\Imports\SertifikatImport, jadi file hasil
 * export bisa diedit lalu diimport kembali; kolom tambahan diabaikan oleh import.
 */
class SertifikatExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0;

    public function __construct(private Builder $query) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'No', 'Nama Lengkap', 'Nama Gelar', 'Instansi', 'Jabatan', 'Skema', 'Kategori',
            'No Skema', 'No Sertifikat', 'No SK', 'Tanggal Rilis', 'Tanggal_Berakhir',
            'Status', 'Lisensi', 'Tampil di Website',
        ];
    }

    /** @param  Sertifikat  $s */
    public function map($s): array
    {
        return [
            ++$this->nomor,
            $s->nama,
            $s->gelar,
            $s->instansi,
            $s->jabatan,
            $s->skema,
            $s->kategori,
            $s->no_skema,
            $s->nomor_sertifikat,
            $s->no_sk,
            $s->tanggal_terbit?->toDateString(),
            $s->tanggal_kadaluarsa?->toDateString(),
            match ($s->status) {
                'expiring' => 'Akan Kadaluarsa',
                'kadaluarsa' => 'Kadaluarsa',
                default => 'Aktif',
            },
            $s->lisensi ? 1 : 0,
            $s->tampil ? 'Ya' : 'Tidak',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        return [1 => ['font' => ['bold' => true]]];
    }
}
