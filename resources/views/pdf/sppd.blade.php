<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: legal portrait; margin: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; line-height: 1.2; }
        .top-meta { width: 48%; margin-bottom: 4px; }
        .top-meta td { padding: 1px 3px; }
        .title { text-align: center; font-weight: 700; font-size: 13px; margin-top: 2px; text-decoration: underline; }
        .subtitle { text-align: center; font-weight: 700; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 3px 5px; vertical-align: top; }
        .main td, .main th { border: 1px solid #222; }
        .no { width: 28px; text-align: center; }
        .label { width: 260px; }
        .label-line { display: table; width: 100%; }
        .label-code { display: table-cell; width: 18px; }
        .label-text { display: table-cell; }
        .sign-top { width: 255px; margin-left: auto; text-align: center; margin-bottom: 8px; }
        .page-break { page-break-before: always; }
        .travel td { border: 1px solid #222; height: 18px; }
        .roman { width: 28px; text-align: center; font-weight: 700; }
        .attention { font-size: 9.5px; text-align: justify; }
        .rich-text p { margin: 0 0 5px; }
        .rich-text ul, .rich-text ol { margin: 0 0 5px 16px; padding: 0; }
        .signature-space { height: 44px; }
        .blank-space { height: 52px; }
        .trip-left { width: 50%; }
        .trip-roman { width: 28px; text-align: center; font-weight: 700; }
        .trip-content { width: 50%; }
        .nested { width: 100%; border-collapse: collapse; }
        .nested td { border: 0; padding: 1px 0; }
        .nested .w-label { width: 118px; }
        .nested .w-colon { width: 10px; text-align: center; }
    </style>
</head>
<body>
@php
    $lama = $sppd->tanggal_berangkat && $sppd->tanggal_kembali
        ? $sppd->tanggal_berangkat->diffInDays($sppd->tanggal_kembali) + 1
        : null;
    $pangkatGol = trim(($sppd->pegawai?->pangkat ?: '').' / '.($sppd->pegawai?->golongan ?: ''), ' /');
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $formatTanggal = function ($tanggal) use ($bulan) {
        return $tanggal ? $tanggal->format('d').' '.$bulan[(int) $tanggal->format('n')].' '.$tanggal->format('Y') : '.......................';
    };
@endphp

    <table class="top-meta">
        <tr><td style="width:80px;">Lampiran</td><td>: .................</td></tr>
        <tr><td>Nomor</td><td>: {{ $sppd->nomor_sppd }}</td></tr>
    </table>
    <div class="title">{{ $template['judul'] }}</div>
    <div class="subtitle">(SPPD)</div>

    <div class="sign-top">
        <table class="nested">
            <tr><td class="w-label">Dikeluarkan di</td><td class="w-colon">:</td><td>{{ $settings['kota_terbit'] }}</td></tr>
            <tr><td>Tanggal</td><td class="w-colon">:</td><td>{{ $formatTanggal($sppd->tanggal_sppd) }}</td></tr>
        </table>
        <div>{{ $settings['jabatan_penandatangan'] }}</div>
        <div>PROVINSI PAPUA TENGAH</div>
        <div class="signature-space"></div>
        <div><strong><u>{{ $settings['nama_penandatangan'] }}</u></strong></div>
        <div>NIP {{ $settings['nip_penandatangan'] }}</div>
    </div>

    <table class="main">
        <tr>
            <td class="no">1</td>
            <td class="label">Pejabat Berwenang yang memberi perintah</td>
            <td>{{ $settings['jabatan_penandatangan'] }}</td>
        </tr>
        <tr>
            <td class="no">2</td>
            <td class="label">Nama<br>NIP</td>
            <td>{{ $sppd->pegawai?->nama }}<br>{{ $sppd->pegawai?->nip }}</td>
        </tr>
        <tr>
            <td class="no">3</td>
            <td class="label">
                <div class="label-line"><span class="label-code">a.</span><span class="label-text">Pangkat dan Golongan ruang gaji Menurut PP No. 8 Tahun 2009</span></div>
                <div class="label-line"><span class="label-code">b.</span><span class="label-text">Jabatan / Instansi</span></div>
                <div class="label-line"><span class="label-code">c.</span><span class="label-text">Tingkat Biaya Perjalanan Dinas</span></div>
            </td>
            <td>{{ $pangkatGol ?: '-' }}<br>{{ $sppd->pegawai?->jabatan }} / {{ $sppd->pegawai?->unit_kerja ?: $settings['nama_instansi'] }}<br>-</td>
        </tr>
        <tr>
            <td class="no">4</td>
            <td class="label">Maksud Perjalanan Dinas</td>
            <td>{{ $sppd->maksud_perjalanan }}</td>
        </tr>
        <tr>
            <td class="no">5</td>
            <td class="label">Alat Angkut yang dipergunakan</td>
            <td>{{ $sppd->alat_angkut }}</td>
        </tr>
        <tr>
            <td class="no">6</td>
            <td class="label">
                <div class="label-line"><span class="label-code">a.</span><span class="label-text">Tempat Berangkat</span></div>
                <div class="label-line"><span class="label-code">b.</span><span class="label-text">Tempat Tujuan</span></div>
            </td>
            <td>{{ $sppd->tempat_berangkat ?: '-' }}<br>{{ $sppd->tempat_tujuan }}</td>
        </tr>
        <tr>
            <td class="no">7</td>
            <td class="label">
                <div class="label-line"><span class="label-code">a.</span><span class="label-text">Lamanya Perjalanan Dinas</span></div>
                <div class="label-line"><span class="label-code">b.</span><span class="label-text">Tanggal Berangkat</span></div>
                <div class="label-line"><span class="label-code">c.</span><span class="label-text">Tanggal Harus Kembali/tiba di tempat</span></div>
            </td>
            <td>{{ $lama ? $lama.' hari' : '-' }}<br>{{ $formatTanggal($sppd->tanggal_berangkat) }}<br>{{ $formatTanggal($sppd->tanggal_kembali) }}</td>
        </tr>
        <tr>
            <td class="no">8</td>
            <td class="label">Pengikut : Nama</td>
            <td>
                <table class="nested">
                    <tr><td style="width: 50%;">Tanggal Lahir</td><td>Keterangan</td></tr>
                    <tr><td style="height: 22px;">&nbsp;</td><td>&nbsp;</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="no">9</td>
            <td class="label">
                <div>Pemberian Anggaran</div>
                <div class="label-line"><span class="label-code">a.</span><span class="label-text">Instansi</span></div>
                <div class="label-line"><span class="label-code">b.</span><span class="label-text">Mata Anggaran</span></div>
            </td>
            <td>{{ $settings['nama_instansi'] }}<br>{{ $sppd->biaya?->sumber_dana ?: '-' }}</td>
        </tr>
        <tr>
            <td class="no">10</td>
            <td class="label">Keterangan lain-lain</td>
            <td>{{ $sppd->biaya?->keterangan ?: '-' }}</td>
        </tr>
    </table>

    <div class="page-break"></div>
    <table class="travel">
        <tr>
            <td class="trip-left">&nbsp;</td>
            <td class="trip-roman">I</td>
            <td class="trip-content">Berangkat dari:<br>(Tempat Kedudukan)<br>Ke:<br>Pada Tanggal:</td>
        </tr>
        @foreach(['II', 'III', 'IV'] as $romawi)
            <tr>
                <td class="trip-roman">{{ $romawi }}</td>
                <td class="trip-content">Tiba:<br>Pada Tanggal:<br>Kepala:<div class="blank-space"></div>(..................................................)<br>NIP.</td>
                <td>Berangkat dari:<br>Ke:<br>Pada Tanggal:<br>Kepala:<div class="blank-space"></div>(..................................................)<br>NIP.</td>
            </tr>
        @endforeach
        <tr>
            <td class="trip-roman">V</td>
            <td class="trip-content">Tiba:<br>Pada Tanggal:<br>Kepala:<div class="blank-space"></div>(..................................................)<br>NIP.</td>
            <td>
                <div class="rich-text">{!! $template['pemeriksaan'] !!}</div>
                <br><br>
                {{ $settings['jabatan_penandatangan'] }}<br>
                Provinsi Papua Tengah
                <div class="blank-space"></div>
                <strong><u>{{ $settings['nama_penandatangan'] }}</u></strong><br>
                NIP {{ $settings['nip_penandatangan'] }}
            </td>
        </tr>
        <tr>
            <td colspan="3" class="attention"><strong>VII. PERHATIAN:</strong> <div class="rich-text">{!! $template['perhatian'] !!}</div></td>
        </tr>
    </table>
</body>
</html>
