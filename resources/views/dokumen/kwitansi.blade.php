<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings['judul_kwitansi'] }} - {{ $sppd->nomor_sppd }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page { size: legal portrait; margin: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; }
        body { background: #eef2f5; color: #111; font-family: "Times New Roman", serif; }
        .paper { width: 216mm; min-height: 356mm; margin: 16px auto; background: #fff; padding: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; box-shadow: 0 8px 24px rgba(15,23,42,.15); }
        .toolbar { width: 216mm; margin: 16px auto 0; display: flex; gap: 8px; justify-content: flex-end; font-family: Arial, sans-serif; }
        .receipt-box { border: 2px solid #333; min-height: 310mm; padding: 9mm 10mm; font-size: 18px; line-height: 1.25; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .receipt-head td { padding: 1px 2px; }
        .label { width: 205px; }
        .colon { width: 18px; text-align: center; }
        .amount-inline { display: inline-block; min-width: 250px; text-align: right; }
        .rich-text p { margin: 0 0 4px; }
        .rich-text ul, .rich-text ol { margin: 0 0 4px 20px; padding: 0; }
        .person-block { width: 54%; margin: 36px 0 28px 245px; }
        .person-block td { padding: 3px 2px; }
        .person-label { width: 105px; }
        .section-caption { margin: 18px 0 22px 245px; }
        .detail-lines { width: 78%; margin-left: 245px; }
        .detail-lines td { padding: 2px 3px; }
        .idx { width: 28px; }
        .item { width: 285px; }
        .formula { width: 250px; text-align: center; }
        .rp { width: 36px; font-weight: 700; }
        .money { width: 150px; text-align: right; font-weight: 700; }
        .total-row td { border-top: 2px solid #111; font-weight: 700; padding-top: 4px; }
        .total-label { text-align: right; }
        .receiver-sign { width: 300px; float: right; text-align: center; margin-top: 78px; }
        .bottom-sign { clear: both; margin-top: 320px; text-align: center; }
        .bottom-sign td { width: 50%; }
        .sign-name { font-weight: 700; text-decoration: underline; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .paper { width: auto; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
        <a class="btn btn-success" href="{{ route('dokumen.kwitansi.pdf', $sppd) }}">PDF</a>
        <a class="btn btn-light" href="{{ route('sppd.show', $sppd) }}">Kembali</a>
    </div>
    <main class="paper">
        @if(!empty($fullHtml))
            {!! $fullHtml !!}
        @else
            @include('partials.kwitansi-content')
        @endif
    </main>
</body>
</html>
