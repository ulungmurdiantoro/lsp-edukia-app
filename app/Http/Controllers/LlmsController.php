<?php

namespace App\Http\Controllers;

use App\Models\Booklet;
use App\Models\Post;
use App\Support\Skemas;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * /llms.txt — panduan konten terstruktur untuk model AI (standar llmstxt.org).
 *
 * Berbeda dari sitemap.xml (untuk crawler mesin pencari), file ini memberi LLM
 * (ChatGPT, Claude, Perplexity, Gemini, Copilot) peta konten ringkas + konteks
 * agar mereka memahami & menyitir 26 skema sertifikasi LSP Edukia secara akurat.
 */
class LlmsController extends Controller
{
    public function index(): Response
    {
        $body = Cache::remember('llms.txt', now()->addHours(6), function (): string {
            $lines = [];

            // ── Identitas lembaga (ringkasan untuk LLM) ─────────────────
            $lines[] = '# LSP Edukia';
            $lines[] = '';
            $lines[] = '> LSP Edukia (LSP Edukasi Global Cendekia) adalah Lembaga Sertifikasi Person '
                .'terakreditasi Komite Akreditasi Nasional (KAN) di Indonesia, dengan 26 skema sertifikasi '
                .'kompetensi pada 7 bidang ('.Skemas::lisensiCount().' skema di antaranya telah berlisensi KAN): '
                .'SPMI ISO 21001, Perguruan Tinggi, Laboratorium ISO/IEC 17025, '
                .'Lifting Engineering, Laboratorium & Pengujian, Sistem Manajemen & Governance, serta '
                .'Research & Innovation. Berkedudukan di Mijen, Kota Semarang, Jawa Tengah.';
            $lines[] = '';
            $lines[] = 'Kontak resmi: WhatsApp '.config('site.whatsapp').' — email '.config('site.email').'.';
            $lines[] = 'Sertifikat yang diterbitkan dapat diverifikasi di '.route('sertifikat').'.';
            $lines[] = 'Jadwal pelaksanaan sertifikasi terbaru per sektor: '.route('jadwal-sertifikasi').'.';
            $lines[] = 'Detail lengkap tiap skema (deskripsi, persyaratan, unit kompetensi): '.route('llms.full').'.';
            $lines[] = '';

            // ── Skema sertifikasi per bidang (aset utama) ───────────────
            $lines[] = '## Skema Sertifikasi Kompetensi';
            $lines[] = '';
            foreach (Skemas::bidangs() as $key => $bidang) {
                $skemas = Skemas::byBidang($key);
                if ($skemas->isEmpty()) {
                    continue;
                }
                $lines[] = '### '.$bidang['label'].' — '.$bidang['judul'];
                foreach ($skemas as $s) {
                    $url = route('skema.show', $s['slug']);
                    $lisensi = $s['lisensi_kan'] ? 'berlisensi KAN' : 'belum berlisensi KAN';
                    $lines[] = "- [Sertifikasi {$s['nama']}]({$url}): kode skema {$s['kode']}, "
                        ."{$s['jumlah_unit']} unit kompetensi, {$lisensi}.";
                }
                $lines[] = '';
            }

            // ── Halaman inti ────────────────────────────────────────────
            $lines[] = '## Halaman Utama';
            $lines[] = '';
            $lines[] = '- [Skema Sertifikasi]('.route('skema').'): daftar lengkap 26 skema sertifikasi kompetensi person.';
            $lines[] = '- [Tentang Kami]('.route('tentang').'): profil & legalitas lembaga.';
            $lines[] = '- [Informasi Publik]('.route('informasi').'): biaya, alur, hak & kewajiban peserta.';
            $lines[] = '- [Daftar Penerima Sertifikat]('.route('sertifikat').'): verifikasi keaslian sertifikat kompetensi.';
            $lines[] = '- [Jadwal Sertifikasi Kompetensi]('.route('jadwal-sertifikasi').'): jadwal pelaksanaan sertifikasi per sektor.';
            $lines[] = '- [Kegiatan & Pelatihan]('.route('kegiatan.index').'): dokumentasi kegiatan, pelatihan, dan asesmen.';
            if (Booklet::aktif()) {
                $lines[] = '- [Booklet]('.route('booklet').'): booklet resmi lembaga untuk dibaca online.';
            }
            $lines[] = '';

            // ── Artikel & blog (konteks tambahan) ───────────────────────
            $posts = Post::published()->latest('published_at')->take(20)->get();
            if ($posts->isNotEmpty()) {
                $lines[] = '## Artikel & Blog';
                $lines[] = '';
                foreach ($posts as $post) {
                    $url = route('blog.show', $post->slug);
                    $ringkasan = trim(Str::limit(strip_tags($post->ringkasan ?: $post->konten), 120));
                    $lines[] = "- [{$post->judul}]({$url})".($ringkasan !== '' ? ": {$ringkasan}" : '');
                }
                $lines[] = '';
            }

            return implode("\n", $lines)."\n";
        });

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * /llms-full.txt — versi lengkap: deskripsi, persyaratan pemohon, dan seluruh
     * unit kompetensi tiap skema. Memberi LLM konteks mendalam agar jawaban mereka
     * tentang isi setiap skema sertifikasi LSP Edukia akurat (bukan hanya judul).
     */
    public function full(): Response
    {
        $body = Cache::remember('llms-full.txt', now()->addHours(6), function (): string {
            $lines = [];

            $lines[] = '# LSP Edukia — Detail Lengkap Skema Sertifikasi';
            $lines[] = '';
            $lines[] = '> Dokumen lengkap berisi deskripsi, persyaratan pemohon, dan seluruh unit '
                .'kompetensi untuk tiap skema sertifikasi LSP Edukia (LSP Edukasi Global Cendekia), '
                .'Lembaga Sertifikasi Person terakreditasi Komite Akreditasi Nasional (KAN) di Indonesia. '
                .'Total 26 skema pada 7 bidang; '.Skemas::lisensiCount().' skema di antaranya telah berlisensi KAN. '
                .'Versi ringkas: '.route('llms').'.';
            $lines[] = '';
            $lines[] = 'Kontak: WhatsApp '.config('site.whatsapp').' — email '.config('site.email')
                .'. Pendaftaran uji kompetensi melalui sistem pendaftaran LSP Edukia '
                .'atau konsultasi via WhatsApp. Verifikasi sertifikat: '.route('sertifikat')
                .'. Jadwal pelaksanaan sertifikasi terbaru: '.route('jadwal-sertifikasi').'.';
            $lines[] = '';

            foreach (Skemas::bidangs() as $key => $bidang) {
                $skemas = Skemas::byBidang($key);
                if ($skemas->isEmpty()) {
                    continue;
                }

                $lines[] = '## '.$bidang['label'].' — '.$bidang['judul'];
                $lines[] = '';

                foreach ($skemas as $s) {
                    $lines[] = '### Sertifikasi '.$s['nama'];
                    $lines[] = '';
                    $lines[] = '- URL: '.route('skema.show', $s['slug']);
                    $lines[] = '- Kode skema: '.$s['kode'];
                    $lines[] = '- Bidang: '.$s['bidang_label'].' ('.$s['bidang_judul'].')';
                    $lines[] = '- Jumlah unit kompetensi: '.$s['jumlah_unit'];
                    $lines[] = '- Status lisensi KAN: '.($s['lisensi_kan'] ? 'Berlisensi KAN' : 'Belum berlisensi KAN');
                    $lines[] = '';
                    $statusLisensi = $s['lisensi_kan']
                        ? 'Skema ini telah berlisensi KAN.'
                        : 'Skema ini belum berlisensi KAN.';
                    $lines[] = '**Deskripsi:** Sertifikasi '.$s['nama'].' adalah skema sertifikasi kompetensi '
                        .'person bidang '.$s['bidang_label'].' di LSP Edukia. '.$statusLisensi.' Skema dengan '
                        .'kode '.$s['kode'].' ini terdiri dari '.$s['jumlah_unit'].' unit kompetensi yang '
                        .'menguji kemampuan pemohon sesuai standar yang berlaku.';
                    $lines[] = '';
                    if (! empty($s['ruang_lingkup'])) {
                        $lines[] = '**Ruang Lingkup:** '.$s['ruang_lingkup'];
                        $lines[] = '';
                    }
                    $lines[] = '**Persyaratan Pemohon:**';
                    foreach ($s['persyaratan'] as $jalur) {
                        $indent = '';
                        if ($jalur['judul'] !== null) {
                            $lines[] = '- '.$jalur['judul'].':';
                            $indent = '  ';
                        }
                        foreach ($jalur['butir'] as $butir) {
                            $lines[] = $indent.'- '.(is_array($butir) ? $butir['teks'] : $butir);
                            foreach (is_array($butir) ? $butir['opsi'] : [] as $opsi) {
                                $lines[] = $indent.'  - '.$opsi;
                            }
                        }
                    }
                    $lines[] = '';
                    $lines[] = '**Unit Kompetensi:**';
                    foreach ($s['units'] as $u) {
                        $lines[] = '- '.$u['kode'].' — '.$u['judul'];
                    }
                    $lines[] = '';
                    if (! empty($s['asesmen'])) {
                        $lines[] = '**Pembobotan & Standar Kelulusan:**';
                        foreach ($s['asesmen']['bobot_soal'] as $b) {
                            $jumlah = is_numeric($b['soal']) ? $b['soal'].' soal' : $b['soal'];
                            $lines[] = '- '.$b['metode'].': '.$jumlah.', '.$b['durasi'].', bobot '.$b['bobot'];
                        }
                        foreach ($s['asesmen']['bobot_rekap'] as $b) {
                            $lines[] = '- '.$b['metode'].': '.$b['bobot'];
                        }
                        foreach ($s['asesmen']['kelulusan'] as $k) {
                            $lines[] = '- '.$k;
                        }
                        $lines[] = '';
                    }
                    $lines[] = '**Survailen:** '.(empty($s['survailen'])
                        ? Skemas::SURVAILEN_TIDAK_DITERAPKAN
                        : Skemas::SURVAILEN_DITERAPKAN.' Metode: '.$s['survailen']['metode'].' Kriteria: '.$s['survailen']['kriteria']);
                    $lines[] = '';
                    $lines[] = '**Resertifikasi:** '.Skemas::RESERTIFIKASI;
                    $lines[] = '';
                }
            }

            return implode("\n", $lines)."\n";
        });

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
