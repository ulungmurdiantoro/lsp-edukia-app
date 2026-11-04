<?php

namespace Tests\Feature;

use App\Exports\SertifikatExport;
use App\Filament\Resources\SertifikatResource\Pages\ListSertifikats;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class SertifikatExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Excel::fake();
        $this->actingAs(User::factory()->admin()->create());
    }

    private function sertifikat(string $nama, string $nomor, array $override = []): Sertifikat
    {
        return Sertifikat::create(array_merge([
            'nama' => $nama,
            'instansi' => 'Universitas Mulawarman',
            'jabatan' => 'Kaprodi',
            'skema' => 'Training of Trainer (ToT) Outcome Based Education (OBE)',
            'kategori' => 'pt',
            'nomor_sertifikat' => $nomor,
            'tanggal_terbit' => '2026-06-10',
            'tanggal_kadaluarsa' => '2029-06-09',
            'lisensi' => true,
            'tampil' => true,
        ], $override));
    }

    private function namaDiExport(SertifikatExport $export): array
    {
        return $export->query()->get()->map(fn (Sertifikat $s) => $export->map($s)[1])->all();
    }

    public function test_export_follows_active_table_search(): void
    {
        $this->sertifikat('Budi Santoso', 'S-1');
        $this->sertifikat('Siti Aminah', 'S-2');

        Livewire::test(ListSertifikats::class)
            ->set('tableSearch', 'Budi')
            ->callAction('export');

        Excel::assertDownloaded(
            'penerima-sertifikat-'.now()->format('Y-m-d').'.xlsx',
            fn (SertifikatExport $export) => $this->namaDiExport($export) === ['Budi Santoso']
        );
    }

    public function test_export_row_contains_instansi_jabatan_and_import_compatible_dates(): void
    {
        $s = $this->sertifikat('Budi Santoso', 'S-1');
        $export = new SertifikatExport(Sertifikat::query());

        $this->assertContains('Tanggal_Berakhir', $export->headings());
        $this->assertSame(
            [1, 'Budi Santoso', null, 'Universitas Mulawarman', 'Kaprodi', $s->skema, 'pt', null, 'S-1', null, '2026-06-10', '2029-06-09', 'Aktif', 1, 'Ya'],
            $export->map($s)
        );
    }

    public function test_bulk_export_only_selected_records(): void
    {
        $budi = $this->sertifikat('Budi Santoso', 'S-1');
        $this->sertifikat('Siti Aminah', 'S-2');

        Livewire::test(ListSertifikats::class)
            ->callTableBulkAction('export', [$budi]);

        Excel::assertDownloaded(
            'penerima-sertifikat-terpilih-'.now()->format('Y-m-d').'.xlsx',
            fn (SertifikatExport $export) => $this->namaDiExport($export) === ['Budi Santoso']
        );
    }
}
