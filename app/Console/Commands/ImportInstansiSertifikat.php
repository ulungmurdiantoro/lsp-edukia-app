<?php

namespace App\Console\Commands;

use App\Models\Sertifikat;
use App\Support\SertifikatExcelHelper;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Lengkapi instansi & jabatan penerima sertifikat dari file "Rekap Email Peserta Serkom"
 * (sheet "Semua Data Email": Nomor Registrasi, Nama Lengkap, Jabatan, Asal Instansi, ...).
 *
 * Rekap peserta dan register sertifikat tidak punya identifier bersama, jadi pencocokan
 * memakai nama ternormalisasi + kode-tengah skema (prefix Nomor Registrasi "ToT.3.2025.00002"
 * ↔ No Skema "EDUKIA-ToT-2024-004"), lalu longgar bertahap: nama tanpa gelar, kemudian nama
 * saja tanpa skema. Bila seseorang muncul beberapa kali, data pelaksanaan terbaru dipakai.
 */
class ImportInstansiSertifikat extends Command
{
    protected $signature = 'sertifikat:import-instansi
        {path : Path file Excel rekap peserta}
        {--timpa : Timpa instansi/jabatan yang sudah terisi}
        {--dry-run : Tampilkan hasil pencocokan tanpa menyimpan}';

    protected $description = 'Isi instansi & jabatan penerima sertifikat dari Excel rekap peserta serkom';

    private const SHEET = 'Semua Data Email';

    public function handle(): int
    {
        $path = $this->argument('path');
        if (! is_file($path)) {
            $this->error("File tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $peserta = $this->bacaRekap($path);
        if ($peserta === null) {
            return self::FAILURE;
        }

        // Indeks bertingkat: [nama lengkap + skema, nama tanpa gelar + skema, nama lengkap, nama tanpa gelar].
        // Baris diurutkan dari pelaksanaan terlama, jadi entri terbaru menimpa yang lama.
        usort($peserta, fn (array $a, array $b) => strcmp($a['tgl'], $b['tgl']));
        $indeks = [[], [], [], []];
        foreach ($peserta as $p) {
            foreach ($this->kunci($p['nama'], $p['skema']) as $i => $k) {
                $indeks[$i][$k] = $p;
            }
        }

        $diisi = 0;
        $tidakCocok = 0;
        $dilewati = 0;

        foreach (Sertifikat::orderBy('id')->get() as $s) {
            $middle = preg_match('/^[A-Za-z]+-([A-Za-z0-9]+)-/', (string) $s->no_skema, $m)
                ? $m[1]
                : SertifikatExcelHelper::middleKodeFor($s->skema);

            $cocok = null;
            foreach ($this->kunci($s->nama, (string) $middle) as $i => $k) {
                if (isset($indeks[$i][$k])) {
                    $cocok = $indeks[$i][$k];
                    break;
                }
            }

            if (! $cocok) {
                $tidakCocok++;
                $this->line("  Tidak ditemukan di rekap: {$s->nama} | {$s->nomor_sertifikat}", verbosity: 'v');

                continue;
            }

            $perubahan = [];
            foreach (['instansi', 'jabatan'] as $kolom) {
                if ($cocok[$kolom] !== '' && ($this->option('timpa') || blank($s->{$kolom}))) {
                    $perubahan[$kolom] = $cocok[$kolom];
                }
            }

            if ($perubahan === []) {
                $dilewati++;

                continue;
            }

            if (! $this->option('dry-run')) {
                $s->update($perubahan);
            }
            $diisi++;
        }

        $mode = $this->option('dry-run') ? ' (dry-run, tidak disimpan)' : '';
        $this->info("Selesai{$mode}! {$diisi} sertifikat diisi, {$dilewati} dilewati (sudah terisi/rekap kosong),{$tidakCocok} tidak ditemukan di rekap (-v untuk daftar).");

        return self::SUCCESS;
    }

    /** @return list<array{nama: string, skema: string, jabatan: string, instansi: string, tgl: string}>|null */
    private function bacaRekap(string $path): ?array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $reader->setLoadSheetsOnly([self::SHEET]);
        $sheet = $reader->load($path)->getSheetByName(self::SHEET);

        if (! $sheet) {
            $this->error('Sheet "'.self::SHEET.'" tidak ada di file ini.');

            return null;
        }

        $rows = $sheet->toArray(null, false, false, false);
        $header = array_map(fn ($h) => SertifikatExcelHelper::clean($h), array_shift($rows) ?? []);
        $kolom = [];
        foreach (['Nomor Registrasi', 'Nama Lengkap', 'Jabatan', 'Asal Instansi', 'Tgl Pelaksanaan'] as $judul) {
            $idx = array_search($judul, $header, true);
            if ($idx === false) {
                $this->error("Kolom \"{$judul}\" tidak ada di sheet ".self::SHEET.'.');

                return null;
            }
            $kolom[$judul] = $idx;
        }

        $peserta = [];
        foreach ($rows as $r) {
            $nama = SertifikatExcelHelper::clean($r[$kolom['Nama Lengkap']] ?? '');
            if ($nama === '') {
                continue;
            }
            $peserta[] = [
                'nama' => $nama,
                'skema' => explode('.', SertifikatExcelHelper::clean($r[$kolom['Nomor Registrasi']] ?? ''))[0],
                'jabatan' => SertifikatExcelHelper::clean($r[$kolom['Jabatan']] ?? ''),
                'instansi' => SertifikatExcelHelper::clean($r[$kolom['Asal Instansi']] ?? ''),
                'tgl' => SertifikatExcelHelper::clean($r[$kolom['Tgl Pelaksanaan']] ?? ''),
            ];
        }

        return $peserta;
    }

    /** Kunci pencocokan dari yang paling ketat ke paling longgar (urutan = indeks). */
    private function kunci(string $nama, string $middleSkema): array
    {
        $lengkap = SertifikatExcelHelper::normalizeNama(SertifikatExcelHelper::clean($nama));
        $inti = $this->namaTanpaGelar($nama);
        $skema = strtoupper($middleSkema);

        return ["{$lengkap}|{$skema}", "{$inti}|{$skema}", $lengkap, $inti];
    }

    /** "Dr. Ir. Budi Santoso, S.T., M.T." → "budi santoso". */
    private function namaTanpaGelar(string $nama): string
    {
        $nama = explode(',', SertifikatExcelHelper::clean($nama))[0];
        $nama = preg_replace('/^((prof|dr|drs|dra|drh|ir|apt|ns|hj|h)\.?\s+)+/i', '', $nama);

        return SertifikatExcelHelper::normalizeNama($nama);
    }
}
