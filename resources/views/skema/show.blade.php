@extends('layouts.app')
{{-- Meta + schema Course/Breadcrumb dikelola via $SEOData dari SkemaController@show. --}}
@push('head')
<link rel="preload" as="image" href="{{ asset('images/hero-skema.jpg') }}" fetchpriority="high">
@endpush

@section('extra-css')
<style>
.sk-hero{background:radial-gradient(700px 400px at 80% -10%,rgba(68,159,229,.25),transparent 60%),linear-gradient(180deg,rgba(10,37,71,.86) 0%,rgba(6,23,46,.94) 100%),url('/images/hero-skema.jpg');background-size:auto,auto,cover;background-position:center;color:#fff}
.sk-hero-inner{padding:40px 0 48px}
.sk-crumb{display:flex;flex-wrap:wrap;gap:6px;align-items:center;font-size:13px;color:rgba(255,255,255,.6);margin-bottom:18px}
.sk-crumb a{color:rgba(255,255,255,.7)}
.sk-crumb a:hover{color:#fff}
.sk-tag{display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);font-size:12px;font-weight:600;letter-spacing:.03em;margin-bottom:14px}
.sk-tag svg{width:13px;height:13px}
.sk-tag--kan{background:rgba(126,224,163,.16);border-color:rgba(126,224,163,.4);color:#9ff0c0}
.sk-tag--nokan{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.22);color:rgba(255,255,255,.72)}
.sk-tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
.sk-tags .sk-tag{margin-bottom:0}
.sk-hero h1{color:#fff;font-size:clamp(26px,3.4vw,40px);line-height:1.1;margin-bottom:12px}
.sk-meta{display:flex;flex-wrap:wrap;gap:18px;margin-top:18px;font-size:13.5px;color:rgba(255,255,255,.72)}
.sk-meta b{color:#fff;font-weight:700}
.sk-body{padding:48px 0 88px;background:var(--cream)}
.sk-grid{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:40px;align-items:flex-start}
.sk-grid>*{min-width:0}
.sk-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:26px 28px;margin-bottom:24px}
.sk-card h2{font-size:20px;margin-bottom:16px;letter-spacing:-.02em}
.sk-lead{font-size:16px;line-height:1.75;color:var(--ink-2)}
.sk-req{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px}
.sk-req li{display:flex;gap:12px;align-items:flex-start;font-size:14.5px;line-height:1.55;color:var(--ink-2)}
.sk-req + .sk-req-judul{margin-top:22px}
.sk-req-judul{font-size:13px;font-weight:700;color:var(--blue-deep);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px}
.sk-req-opsi{list-style:none;padding:0;margin:8px 0 0;display:flex;flex-direction:column;gap:6px;font-size:14px}
.sk-req .ck{width:22px;height:22px;border-radius:50%;background:var(--blue-50);color:var(--blue-deep);display:grid;place-items:center;flex:0 0 auto;margin-top:1px}
.unit-table{width:100%;border-collapse:collapse}
.unit-table th{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;padding:0 0 10px;text-align:left;border-bottom:1px solid var(--line-2)}
.unit-table td{padding:10px 0;font-size:13.5px;vertical-align:top;border-bottom:1px solid var(--cream-2)}
.unit-table tr:last-child td{border-bottom:none}
.unit-code{color:var(--blue-deep);font-family:ui-monospace,monospace;font-size:11.5px;white-space:nowrap;padding-right:14px;font-weight:600;min-width:130px}
.unit-title{color:var(--ink-2);line-height:1.5}
.unit-table td.num,.unit-table th.num{text-align:right;white-space:nowrap;padding-left:14px}
.sk-sub{font-size:15px;font-weight:700;color:var(--ink);margin:24px 0 10px}
.sk-sub:first-of-type{margin-top:0}
.sk-ol{margin:0;padding-left:22px;display:flex;flex-direction:column;gap:9px;font-size:14.5px;line-height:1.6;color:var(--ink-2)}
.sk-cap{font-size:12.5px;color:var(--muted);margin-top:8px}
.sk-doc{font-size:13px;color:var(--muted);margin-top:14px;line-height:1.55}
.sk-text{font-size:14.5px;line-height:1.7;color:var(--ink-2);margin:0}
.sk-side{position:sticky;top:90px}
.sk-cta{background:linear-gradient(135deg,var(--navy-800),var(--navy-900));border-radius:16px;padding:24px;color:#fff}
.sk-cta h3{color:#fff;font-size:18px;margin-bottom:8px}
.sk-cta p{color:rgba(255,255,255,.72);font-size:13.5px;line-height:1.55;margin-bottom:16px}
.sk-cta .btn{width:100%;justify-content:center;margin-bottom:10px}
.sk-cta .wa{display:flex;align-items:center;justify-content:center;gap:8px;background:#25d366;color:#fff;height:46px;border-radius:999px;font-weight:600;font-size:14px}
.sk-rel{margin-top:18px}
.sk-rel h4{font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:12px}
.sk-rel a{display:block;background:#fff;border:1px solid var(--line);border-radius:12px;padding:13px 15px;font-size:13.5px;font-weight:600;color:var(--ink);margin-bottom:8px;line-height:1.4;transition:all .15s}
.sk-rel a:hover{border-color:var(--blue);color:var(--navy-800);transform:translateX(2px)}
.sk-hero h1,.sk-lead,.sk-text,.sk-ol{overflow-wrap:anywhere}
@media(max-width:900px){.sk-grid{grid-template-columns:minmax(0,1fr)}.sk-side{position:static}}
@media(max-width:600px){
  .sk-card{padding:20px 18px}
  .unit-code{min-width:0;padding-right:10px}
  .unit-table th,.unit-table td.num,.unit-table th.num{white-space:normal}
  .unit-table td.num,.unit-table th.num{padding-left:8px}
  .sk-meta{gap:8px 18px}
}
</style>
@endsection

@section('content')
<div class="sk-hero">
  <div class="wrap sk-hero-inner">
    <nav class="sk-crumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a> ›
      <a href="{{ route('skema') }}">Skema Sertifikasi</a> ›
      <a href="{{ route('skema.bidang', $skema['bidang']) }}">{{ $skema['bidang_label'] }}</a> ›
      <span>{{ Str::limit($skema['nama'], 40) }}</span>
    </nav>
    <div class="sk-tags">
      <span class="sk-tag">{{ $skema['bidang_label'] }}</span>
      @if($skema['lisensi_kan'])
      <span class="sk-tag sk-tag--kan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12l5 5L20 6"/></svg> Berlisensi KAN</span>
      @else
      <span class="sk-tag sk-tag--nokan">Belum Berlisensi KAN</span>
      @endif
    </div>
    <h1>Sertifikasi {{ $skema['nama'] }}</h1>
    <div class="sk-meta">
      @if($skema['kode'])<span>Kode Skema: <b>{{ $skema['kode'] }}</b></span>@endif
      <span>Jumlah unit kompetensi: <b>{{ $skema['jumlah_unit'] }}</b></span>
      @if(!empty($skema['gelar']))<span>Gelar Profesional: <b>{{ $skema['gelar'] }}</b></span>@endif
    </div>
  </div>
</div>

<div class="sk-body">
  <div class="wrap sk-grid">
    <div>
      <div class="sk-card">
        <h2>Tentang Skema</h2>
        <p class="sk-lead">Skema sertifikasi <b>{{ $skema['nama'] }}</b> merupakan bagian dari bidang
          <a href="{{ route('skema.bidang', $skema['bidang']) }}" style="color:var(--blue-deep);font-weight:600">{{ $skema['bidang_judul'] }}</a>
          yang diselenggarakan LSP Edukia (LSP Edukasi Global Cendekia), lembaga sertifikasi person
          terakreditasi <b>KAN (Komite Akreditasi Nasional)</b>. Uji kompetensi mencakup <b>{{ $skema['jumlah_unit'] }} unit kompetensi</b>@if($skema['lisensi_kan'])
          dan menghasilkan Sertifikat Kompetensi <b>berlisensi KAN</b> yang diakui secara nasional.@else.
          Skema ini merupakan skema sertifikasi LSP Edukia yang <b>belum berlisensi KAN</b>.@endif</p>
        @if(!empty($skema['ruang_lingkup']))
        <p class="sk-lead" style="margin-top:12px"><b>Ruang lingkup:</b> {{ $skema['ruang_lingkup'] }}</p>
        @endif
        @if(!empty($skema['dokumen']))
        <p class="sk-doc">Mengacu pada dokumen skema {{ $skema['kode'] }} Revisi {{ $skema['dokumen']['revisi'] }}, berlaku efektif {{ $skema['dokumen']['tgl_efektif'] }}.</p>
        @endif
      </div>

      @if(!empty($skema['gelar']))
      <div class="sk-card">
        <h2>Gelar Profesional</h2>
        <p class="sk-lead">Pemegang sertifikat kompetensi skema ini berhak menyandang Gelar Profesional <b>{{ $skema['gelar'] }}</b> di belakang nama.</p>
      </div>
      @endif

      <div class="sk-card">
        <h2>Persyaratan Pemohon</h2>
        @foreach($skema['persyaratan'] as $jalur)
          @if($jalur['judul'])
            <h3 class="sk-req-judul">{{ $jalur['judul'] }}</h3>
          @endif
          <ul class="sk-req">
            @foreach($jalur['butir'] as $butir)
              <li><span class="ck"><svg class="icon"><use href="#i-shield"></use></svg></span>
                @if(is_array($butir))
                  <div>{{ $butir['teks'] }}
                    <ul class="sk-req-opsi">
                      @foreach($butir['opsi'] as $opsi)
                        <li>{{ $opsi }}</li>
                      @endforeach
                    </ul>
                  </div>
                @else
                  {{ $butir }}
                @endif
              </li>
            @endforeach
          </ul>
        @endforeach
      </div>

      <div class="sk-card">
        <h2>Unit Kompetensi ({{ $skema['jumlah_unit'] }})</h2>
        <table class="unit-table">
          <thead><tr><th>Kode Unit</th><th>Judul Unit Kompetensi</th></tr></thead>
          <tbody>
            @foreach($skema['units'] as $unit)
              <tr><td class="unit-code">{{ $unit['kode'] }}</td><td class="unit-title">{{ $unit['judul'] }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if(!empty($skema['asesmen']))
      <div class="sk-card">
        <h2>Metode Asesmen &amp; Standar Kelulusan</h2>
        <h3 class="sk-sub">Metode penilaian</h3>
        <ol class="sk-ol">
          @foreach($skema['asesmen']['metode'] as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ol>

        <h3 class="sk-sub">Bobot penilaian per metode ujian</h3>
        <table class="unit-table">
          <thead><tr><th>Metode Ujian</th><th class="num">Jumlah Soal</th><th class="num">Lama Pengerjaan</th><th class="num">Proporsi Nilai</th></tr></thead>
          <tbody>
            @foreach($skema['asesmen']['bobot_soal'] as $row)
              <tr><td class="unit-title">{{ $row['metode'] }}</td><td class="unit-title num">{{ $row['soal'] }}</td><td class="unit-title num">{{ $row['durasi'] }}</td><td class="unit-title num">{{ $row['bobot'] }}</td></tr>
            @endforeach
          </tbody>
        </table>
        <p class="sk-cap">Evaluasi per unit kompetensi.</p>

        @if(!empty($skema['asesmen']['bobot_rekap']))
        <h3 class="sk-sub">Rekapitulasi pembobotan</h3>
        <table class="unit-table">
          <thead><tr><th>Metode Ujian</th><th class="num">Proporsi Nilai</th></tr></thead>
          <tbody>
            @foreach($skema['asesmen']['bobot_rekap'] as $row)
              <tr><td class="unit-title">{{ $row['metode'] }}</td><td class="unit-title num">{{ $row['bobot'] }}</td></tr>
            @endforeach
          </tbody>
        </table>
        @endif

        <h3 class="sk-sub">Standar kelulusan</h3>
        <ol class="sk-ol">
          @foreach($skema['asesmen']['kelulusan'] as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ol>
      </div>
      @endif

      @if(!empty($skema['kode_etik']))
      <div class="sk-card">
        <h2>Aturan Pelaksanaan (Code of Conduct)</h2>
        <p class="sk-text" style="margin-bottom:12px">Pemegang sertifikat wajib:</p>
        <ol class="sk-ol" type="a">
          @foreach($skema['kode_etik'] as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ol>
      </div>
      @endif

      <div class="sk-card">
        <h2>Survailen &amp; Resertifikasi</h2>
        <p class="sk-text">Sertifikat kompetensi disahkan Ketua LSP Edukia dengan masa berlaku <b>3 tahun</b>.</p>
        <h3 class="sk-sub" style="margin-top:20px">Survailen</h3>
        @if(!empty($skema['survailen']))
          <p class="sk-text">{{ \App\Support\Skemas::SURVAILEN_DITERAPKAN }}</p>
          <p class="sk-text" style="margin-top:10px"><b>Metode:</b> {{ $skema['survailen']['metode'] }}</p>
          <p class="sk-text" style="margin-top:10px"><b>Kriteria:</b> {{ $skema['survailen']['kriteria'] }}</p>
        @else
          <p class="sk-text">{{ \App\Support\Skemas::SURVAILEN_TIDAK_DITERAPKAN }}</p>
        @endif
        <h3 class="sk-sub">Resertifikasi</h3>
        <p class="sk-text">{{ \App\Support\Skemas::RESERTIFIKASI }}</p>
      </div>
    </div>

    <aside class="sk-side">
      <div class="sk-cta">
        <h3>Daftar Sertifikasi Ini</h3>
        <p>Isi formulir permohonan (FR.APL.01) dan persetujuan asesmen (FR.AK.01) melalui sistem pendaftaran LSP Edukia, atau konsultasikan jadwal dan biaya untuk skema {{ Str::limit($skema['nama'], 50) }} bersama tim kami.</p>
        <a class="wa" href="https://wa.me/{{ config('site.whatsapp') }}?text={{ urlencode('Halo, saya ingin mendaftar sertifikasi ' . $skema['nama']) }}" target="_blank" rel="noopener">
          <svg class="icon"><use href="#i-wa"></use></svg> Konsultasi via WhatsApp
        </a>
        <a class="wa" href="{{ route('skema') }}" style="background:rgba(255,255,255,.1);margin-top:10px">Lihat semua skema</a>
      </div>

      @if($related->isNotEmpty())
      <div class="sk-rel">
        <h4>Skema {{ $skema['bidang_label'] }} lainnya</h4>
        @foreach($related as $r)
          <a href="{{ route('skema.show', $r['slug']) }}">{{ $r['nama'] }}</a>
        @endforeach
      </div>
      @endif
    </aside>
  </div>
</div>
@endsection
