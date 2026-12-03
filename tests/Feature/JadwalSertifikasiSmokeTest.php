<?php

namespace Tests\Feature;

use App\Filament\Resources\JadwalSertifikasiResource\Pages\CreateJadwalSertifikasi;
use App\Filament\Resources\JadwalSertifikasiResource\Pages\ListJadwalSertifikasis;
use App\Models\JadwalSertifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JadwalSertifikasiSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_jadwal_sertifikasi_page_renders(): void
    {
        JadwalSertifikasi::create([
            'skema' => 'Auditor Internal SPMI Terintegrasi ISO 21001:2018',
            'bidang' => 'spmi',
            'tanggal_sertifikasi' => '2026-06-30',
            'tampil' => true,
        ]);

        $this->get(route('jadwal-sertifikasi'))
            ->assertOk()
            ->assertSee('Juni 2026')
            ->assertSee('Auditor Internal SPMI Terintegrasi ISO 21001:2018');
    }

    public function test_active_jadwal_links_to_matching_skema_page_but_past_one_does_not(): void
    {
        JadwalSertifikasi::create([
            'skema' => 'Corporate Legal Officer',
            'bidang' => 'manajemen',
            'tanggal_sertifikasi' => now()->addMonth()->toDateString(),
            'tampil' => true,
        ]);
        JadwalSertifikasi::create([
            'skema' => 'Quality Assurance Officer',
            'bidang' => 'manajemen',
            'tanggal_sertifikasi' => now()->subMonth()->toDateString(),
            'tampil' => true,
        ]);

        $this->get(route('jadwal-sertifikasi'))
            ->assertOk()
            ->assertSee(route('skema.show', 'corporate-legal-officer'))
            ->assertDontSee(route('skema.show', 'quality-assurance-officer'))
            ->assertSee('Selesai');
    }

    public function test_admin_can_view_jadwal_sertifikasi_list(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/jadwal-sertifikasis')->assertOk();
    }

    public function test_admin_list_puts_past_jadwal_at_the_end(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $lewat = JadwalSertifikasi::create([
            'skema' => 'Quality Assurance Officer',
            'bidang' => 'manajemen',
            'tanggal_sertifikasi' => now()->subDays(3)->toDateString(),
            'tampil' => true,
        ]);
        $nanti = JadwalSertifikasi::create([
            'skema' => 'Corporate Legal Officer',
            'bidang' => 'manajemen',
            'tanggal_sertifikasi' => now()->addMonth()->toDateString(),
            'tampil' => true,
        ]);
        $hariIni = JadwalSertifikasi::create([
            'skema' => 'Auditor Internal SPMI Terintegrasi ISO 21001:2018',
            'bidang' => 'spmi',
            'tanggal_sertifikasi' => now()->toDateString(),
            'tampil' => true,
        ]);

        Livewire::test(ListJadwalSertifikasis::class)
            ->assertCanSeeTableRecords([$hariIni, $nanti, $lewat], inOrder: true);
    }

    public function test_admin_can_view_jadwal_sertifikasi_create_form(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/jadwal-sertifikasis/create')->assertOk();
    }

    public function test_admin_can_create_jadwal_sertifikasi_via_livewire_form(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateJadwalSertifikasi::class)
            ->fillForm([
                'skema' => 'Corporate Legal Officer',
                'tanggal_sertifikasi' => '2026-09-01',
                'tampil' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $record = JadwalSertifikasi::where('skema', 'Corporate Legal Officer')->first();
        $this->assertNotNull($record);
        $this->assertSame('manajemen', $record->bidang);
    }

    public function test_rentang_tanggal_format(): void
    {
        $jadwal = fn (?string $selesai) => new JadwalSertifikasi([
            'tanggal_sertifikasi' => '2026-12-10',
            'tanggal_selesai' => $selesai,
        ]);

        $this->assertSame('10 Des 2026', $jadwal(null)->rentang_tanggal);
        $this->assertSame('10 Des 2026', $jadwal('2026-12-10')->rentang_tanggal);
        $this->assertSame('10 – 12 Des 2026', $jadwal('2026-12-12')->rentang_tanggal);
        $this->assertSame('10 Des 2026 – 02 Jan 2027', $jadwal('2027-01-02')->rentang_tanggal);
        $this->assertSame(
            '28 Nov – 02 Des 2026',
            (new JadwalSertifikasi(['tanggal_sertifikasi' => '2026-11-28', 'tanggal_selesai' => '2026-12-02']))->rentang_tanggal
        );
    }

    public function test_ongoing_multi_day_jadwal_stays_upcoming_on_public_page(): void
    {
        JadwalSertifikasi::create([
            'skema' => 'Corporate Legal Officer',
            'bidang' => 'manajemen',
            'tanggal_sertifikasi' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'tampil' => true,
        ]);

        $this->get(route('jadwal-sertifikasi'))
            ->assertOk()
            ->assertSee(route('skema.show', 'corporate-legal-officer'))
            ->assertDontSee('<span class="jadwal-status-done">', false);
    }

    public function test_admin_rejects_end_date_before_start_date(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateJadwalSertifikasi::class)
            ->fillForm([
                'skema' => 'Corporate Legal Officer',
                'tanggal_sertifikasi' => '2026-09-05',
                'tanggal_selesai' => '2026-09-01',
            ])
            ->call('create')
            ->assertHasFormErrors(['tanggal_selesai']);

        Livewire::test(CreateJadwalSertifikasi::class)
            ->fillForm([
                'skema' => 'Corporate Legal Officer',
                'tanggal_sertifikasi' => '2026-09-01',
                'tanggal_selesai' => '2026-09-03',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('2026-09-03', JadwalSertifikasi::first()->tanggal_selesai->toDateString());
    }
}
