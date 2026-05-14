<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: legal portrait; margin: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; line-height: 1.45; }
        .kop { border-bottom: {{ $settings['kop_garis_px'] }}px solid #111; padding-bottom: 7px; margin-bottom: 22px; text-align: center; position: relative; min-height: {{ max(22, (float) $settings['kop_logo_lebar_mm'] + 4) }}mm; }
        .logo { position: absolute; left: {{ $settings['kop_logo_kiri_mm'] }}mm; top: {{ $settings['kop_logo_atas_mm'] }}mm; width: {{ $settings['kop_logo_lebar_mm'] }}mm; height: {{ $settings['kop_logo_lebar_mm'] }}mm; border: 1px solid #777; text-align: center; font-size: 9px; line-height: {{ $settings['kop_logo_lebar_mm'] }}mm; color: #666; }
        .logo img { width: {{ max(1, (float) $settings['kop_logo_lebar_mm'] - 1) }}mm; max-height: {{ max(1, (float) $settings['kop_logo_lebar_mm'] - 1) }}mm; object-fit: contain; margin-top: .5mm; }
        .kop .prov { font-size: {{ $settings['kop_font_pemerintah_pt'] }}pt; font-weight: 700; letter-spacing: .3px; }
        .kop .instansi { font-family: DejaVu Serif, serif; font-size: {{ $settings['kop_font_instansi_pt'] }}pt; font-weight: 700; line-height: 1.05; }
        .kop .alamat { font-size: {{ $settings['kop_font_alamat_pt'] }}pt; }
        .doc-title { text-align: center; margin: 20px 0 30px; }
        .doc-title .main { font-size: 16px; font-weight: 700; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 4px 6px; vertical-align: top; }
        .identity { width: 76%; margin: 0 auto 24px; }
        .identity td:first-child { width: 120px; }
        .colon { width: 12px; text-align: center; }
        .pegawai { margin: 12px 0 18px; }
        .pegawai th, .pegawai td { border: 1px solid #222; padding: 6px; }
        .pegawai th { text-align: center; font-weight: 700; }
        .detail td:first-child { width: 155px; }
        .rich-text p { margin: 0 0 8px; }
        .rich-text ul, .rich-text ol { margin: 0 0 8px 18px; padding: 0; }
        .qr { margin-top: 20px; font-size: 10px; color: #333; }
        .qr img { width: 74px; height: 74px; }
        .sign { width: 285px; float: right; text-align: center; margin-top: 26px; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="logo">@if($logoDataUri)<img src="{{ $logoDataUri }}" alt="Logo">@else LOGO @endif</div>
        <div class="prov">{{ $settings['nama_pemerintah'] }}</div>
        <div class="instansi">{{ $settings['nama_instansi'] }}</div>
        <div class="alamat">{{ $settings['alamat_instansi'] }}</div>
    </div>

    <div class="doc-title">
        <div class="main">{{ $template['judul'] }}</div>
        <div>Nomor: {{ $suratTugas->nomor_surat }}</div>
    </div>

    <div class="rich-text">{!! $template['pembuka'] !!}</div>
    <table class="identity">
        <tr><td>Nama</td><td class="colon">:</td><td>Pejabat Penandatangan</td></tr>
        <tr><td>NIP</td><td class="colon">:</td><td>-</td></tr>
        <tr><td>Pangkat/Gol.</td><td class="colon">:</td><td>-</td></tr>
        <tr><td>Jabatan</td><td class="colon">:</td><td>Pimpinan</td></tr>
        <tr><td>Instansi</td><td class="colon">:</td><td>{{ $settings['nama_instansi'] }}</td></tr>
    </table>

    <div class="rich-text">{!! $template['perintah'] !!}</div>
    <table class="pegawai">
        <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th>Nama</th>
            <th style="width: 21%;">NIP</th>
            <th style="width: 22%;">Jabatan</th>
            <th style="width: 18%;">Pangkat/Gol.</th>
        </tr>
        </thead>
        <tbody>
        @foreach($suratTugas->pegawais as $pegawai)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td>{{ $pegawai->nama }}</td>
                <td>{{ $pegawai->nip }}</td>
                <td>{{ $pegawai->jabatan }}</td>
                <td>{{ trim(($pegawai->pangkat ?: '').'/'.($pegawai->golongan ?: ''), '/') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="detail">
        <tr><td>Untuk</td><td class="colon">:</td><td>{{ $suratTugas->maksud_perjalanan }}</td></tr>
        <tr><td>Tempat Berangkat</td><td class="colon">:</td><td>{{ $suratTugas->tempat_berangkat ?: '-' }}</td></tr>
        <tr><td>Tempat Tujuan</td><td class="colon">:</td><td>{{ $suratTugas->tempat_tujuan }}</td></tr>
        <tr><td>Tanggal Berangkat</td><td class="colon">:</td><td>{{ $suratTugas->tanggal_berangkat?->format('d/m/Y') }}</td></tr>
        <tr><td>Tanggal Kembali</td><td class="colon">:</td><td>{{ $suratTugas->tanggal_kembali?->format('d/m/Y') }}</td></tr>
    </table>

    <div class="rich-text">{!! $template['penutup'] !!}</div>

    <div class="qr">
        <img src="{{ $qr }}" alt="QR validasi">
        <div>Scan untuk validasi dokumen.</div>
    </div>

    <div class="sign">
        <div>Dikeluarkan di: {{ $settings['kota_terbit'] }}</div>
        <div>Tanggal: {{ $suratTugas->tanggal_surat?->format('d/m/Y') }}</div>
        <br>
        <div>{{ $settings['jabatan_penandatangan'] }}</div>
        <div>PROVINSI PAPUA TENGAH</div>
        <br><br><br>
        <div><strong>{{ $settings['nama_penandatangan'] }}</strong></div>
        <div>NIP {{ $settings['nip_penandatangan'] }}</div>
    </div>
    <div class="clear"></div>
</body>
</html>
