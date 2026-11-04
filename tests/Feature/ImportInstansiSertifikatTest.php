<?php

namespace Tests\Feature;

use App\Models\Sertifikat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class ImportInstansiSertifikatTest extends TestCase
{
    use RefreshDatabase;

    private string $path;

    protected function setUp(): void
    {
        parent::setUp();

        $book = new Spreadsheet;
        $book->getActiveSheet()->setTitle('Ringkasan');
        $sheet = $book->createSheet()->setTitle('Semua Data Email');
        $sheet->fromArray([
            ['No', 'Tahun', 'File Sumber', 'Batch', 'Tgl Pelaksanaan', 'Baris di File', 'Nomor Registrasi', 'Nama Lengkap', 'Jenis Kelamin', 'Jabatan', 'Asal Instansi', 'Skema Sertifikasi', 'Email'],
            [1, '2025', 'a.xlsx', '1', '2025-06-19', 7, 'ToT.3.2025.00002', 'Dr. Budi Santoso, S.T., M.T.', 'Laki-Laki', 'Dosen', 'Universitas Lama', 'ToT', 'budi@x.id'],
            [2, '2026', 'b.xlsx', '2', '2026-06-05', 8, 'ToT.1.2026.00003', 'Dr. Budi Santoso, S.T., M.T.', 'Laki-Laki', 'Kaprodi', 'Universitas Mulawarman', 'ToT', 'budi@x.id'],
            [3, '2026', 'c.xlsx', '1', '2026-09-02', 9, 'GLP.2.2026.00001', 'Sri Widayati, A. Md. AK', 'Perempuan', 'Admin Lab. Riset', 'FK UII', 'GLP', 'sri@x.id'],
        ]);
        $this->path = tempnam(sys_get_temp_dir(), 'rekap').'.xlsx';
        (new Xlsx($book))->save($this->path);
    }

    protected function tearDown(): void
    {
        @unlink($this->path);
        parent::tearDown();
    }

    private function sertifikat(array $override): Sertifikat
    {
        return Sertifikat::create(array_merge([
            'skema' => 'Training of Trainer (ToT) Outcome Based Education (OBE)',
            'kategori' => 'pt',
            'no_skema' => 'EDUKIA-ToT-2024-004',
            'tanggal_terbit' => '2026-06-10',
            'tampil' => true,
        ], $override));
    }

    public function test_fills_latest_instansi_and_jabatan_matching_name_without_titles(): void
    {
        $budi = $this->sertifikat(['nama' => 'Budi Santoso, ST., MT', 'nomor_sertifikat' => 'S-1']);
        $sri = $this->sertifikat([
            'nama' => 'Sri Widayati, A.Md.AK', 'nomor_sertifikat' => 'S-2', 'no_skema' => null,
            'skema' => 'GLP Laboratory Officer', 'kategori' => 'labtest',
        ]);
        $lain = $this->sertifikat(['nama' => 'Orang Lain', 'nomor_sertifikat' => 'S-3']);

        $this->artisan('sertifikat:import-instansi', ['path' => $this->path])->assertSuccessful();

        $this->assertSame('Universitas Mulawarman', $budi->fresh()->instansi);
        $this->assertSame('Kaprodi', $budi->fresh()->jabatan);
        $this->assertSame('FK UII', $sri->fresh()->instansi);
        $this->assertNull($lain->fresh()->instansi);
    }

    public function test_existing_values_are_kept_unless_timpa(): void
    {
        $budi = $this->sertifikat(['nama' => 'Dr. Budi Santoso, S.T., M.T.', 'nomor_sertifikat' => 'S-1', 'instansi' => 'Isian Admin']);

        $this->artisan('sertifikat:import-instansi', ['path' => $this->path])->assertSuccessful();
        $this->assertSame('Isian Admin', $budi->fresh()->instansi);
        $this->assertSame('Kaprodi', $budi->fresh()->jabatan);

        $this->artisan('sertifikat:import-instansi', ['path' => $this->path, '--timpa' => true])->assertSuccessful();
        $this->assertSame('Universitas Mulawarman', $budi->fresh()->instansi);
    }

    public function test_dry_run_saves_nothing(): void
    {
        $budi = $this->sertifikat(['nama' => 'Dr. Budi Santoso, S.T., M.T.', 'nomor_sertifikat' => 'S-1']);

        $this->artisan('sertifikat:import-instansi', ['path' => $this->path, '--dry-run' => true])->assertSuccessful();

        $this->assertNull($budi->fresh()->instansi);
    }
}
