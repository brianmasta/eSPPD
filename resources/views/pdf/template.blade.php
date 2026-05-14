<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: legal portrait; margin: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: {{ $fontSize ?? 11 }}px; color: #111; line-height: 1.28; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; }
        p { margin: 0 0 8px; }
        ul, ol { margin: 0 0 8px 18px; padding: 0; }
        .page-break { page-break-before: always; }
        .kop { border-bottom: {{ $settings['kop_garis_px'] }}px solid #111; padding-bottom: 7px; margin-bottom: 22px; text-align: center; position: relative; min-height: {{ max(22, (float) $settings['kop_logo_lebar_mm'] + 4) }}mm; }
        .logo { position: absolute; left: {{ $settings['kop_logo_kiri_mm'] }}mm; top: {{ $settings['kop_logo_atas_mm'] }}mm; width: {{ $settings['kop_logo_lebar_mm'] }}mm; height: {{ $settings['kop_logo_lebar_mm'] }}mm; border: 1px solid #777; text-align: center; font-size: 9px; line-height: {{ $settings['kop_logo_lebar_mm'] }}mm; color: #666; }
        .logo img { width: {{ max(1, (float) $settings['kop_logo_lebar_mm'] - 1) }}mm; max-height: {{ max(1, (float) $settings['kop_logo_lebar_mm'] - 1) }}mm; object-fit: contain; margin-top: .5mm; }
        .kop .prov { font-size: {{ $settings['kop_font_pemerintah_pt'] }}pt; font-weight: 700; }
        .kop .instansi { font-family: DejaVu Serif, serif; font-size: {{ $settings['kop_font_instansi_pt'] }}pt; font-weight: 700; line-height: 1.05; }
        .kop .alamat { font-size: {{ $settings['kop_font_alamat_pt'] }}pt; }
        .pdf-table th, .pdf-table td { border: 1px solid #222; padding: 4px 5px; }
        .sign-box { width: 280px; margin-left: auto; text-align: center; }
        .sign-space { height: 58px; }
        .qr-box { font-size: 10px; color: #333; }
        .qr-box img { width: 72px; height: 72px; }
        .receipt-box { border: 2px solid #333; min-height: 310mm; padding: 9mm 10mm; font-family: DejaVu Serif, serif; font-size: 13px; line-height: 1.25; }
        .receipt-head td { padding: 1px 2px; }
        .label { width: 155px; }
        .colon { width: 16px; text-align: center; }
        .amount-inline { display: inline-block; min-width: 190px; text-align: right; }
        .person-block { width: 58%; margin: 26px 0 22px 210px; }
        .person-block td { padding: 3px 2px; }
        .person-label { width: 78px; }
        .section-caption { margin: 18px 0 22px 210px; }
        .detail-lines { width: 76%; margin-left: 210px; }
        .detail-lines td { padding: 2px 3px; }
        .idx { width: 22px; }
        .item { width: 205px; }
        .formula { width: 205px; text-align: center; }
        .rp { width: 26px; font-weight: 700; }
        .money { width: 112px; text-align: right; font-weight: 700; }
        .total-row td { border-top: 2px solid #111; font-weight: 700; padding-top: 4px; }
        .total-label { text-align: right; }
        .receiver-sign { width: 245px; float: right; text-align: center; margin-top: 66px; }
        .bottom-sign { clear: both; margin-top: 250px; text-align: center; }
        .bottom-sign td { width: 50%; }
        .sign-name { font-weight: 700; text-decoration: underline; }
    </style>
</head>
<body>
    {!! $html !!}
</body>
</html>
