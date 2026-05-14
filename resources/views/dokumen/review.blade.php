<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #edf2f7; }
        .toolbar { height: 58px; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 16px; background: #fff; border-bottom: 1px solid #d7dee8; }
        iframe { width: 100%; height: calc(100vh - 58px); border: 0; background: #777; }
        @media print {
            .toolbar { display: none; }
            iframe { height: 100vh; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>
            <strong>{{ $title }}</strong>
            <div class="text-secondary small">Periksa tampilan dokumen sebelum dicetak.</div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-success" type="button" onclick="document.getElementById('pdf-frame').contentWindow.print()">Cetak</button>
            <a class="btn btn-outline-secondary" href="{{ $pdfUrl }}" target="_blank">Buka PDF</a>
            <a class="btn btn-light" href="{{ $backUrl }}">Kembali</a>
        </div>
    </div>
    <iframe id="pdf-frame" src="{{ $pdfUrl }}"></iframe>
</body>
</html>
