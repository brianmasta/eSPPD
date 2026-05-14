<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: legal portrait; margin: {{ $settings['margin_atas_mm'] }}mm {{ $settings['margin_kanan_mm'] }}mm {{ $settings['margin_bawah_mm'] }}mm {{ $settings['margin_kiri_mm'] }}mm; }
        body { font-family: DejaVu Serif, serif; font-size: 13px; color: #111; line-height: 1.25; }
        .receipt-box { border: 2px solid #333; min-height: 310mm; padding: 9mm 10mm; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .receipt-head td { padding: 1px 2px; }
        .label { width: 155px; }
        .colon { width: 16px; text-align: center; }
        .amount-inline { display: inline-block; min-width: 190px; text-align: right; }
        .rich-text p { margin: 0 0 4px; }
        .rich-text ul, .rich-text ol { margin: 0 0 4px 16px; padding: 0; }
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
    @include('partials.kwitansi-content')
</body>
</html>
