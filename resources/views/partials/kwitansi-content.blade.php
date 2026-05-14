@php
    $biaya = $sppd->biaya;
    $tanggalKwitansi = $biaya?->tanggal_kwitansi ?: $sppd->tanggal_sppd ?: now();
    $formatMoney = fn ($value) => number_format((float) $value, 2, ',', '.');
    $rincian = [
        ['label' => 'Biaya Transportasi Pergi', 'formula' => null, 'amount' => $biaya?->harga_tiket_pergi ?? 0],
        ['label' => 'Biaya Transportasi Pulang', 'formula' => null, 'amount' => $biaya?->harga_tiket_pulang ?? 0],
        ['label' => 'Biaya Penginapan Hotel', 'formula' => '( Rp '.$formatMoney($biaya?->harga_hotel_penginapan ?? 0).' x '.(int) ($biaya?->lama_menginap ?? 0).' Hari )', 'amount' => $biaya?->total_penginapan ?? 0],
        ['label' => 'Uang Harian/Lumpsum', 'formula' => '( Rp '.$formatMoney($biaya?->uang_harian_lumsum ?? 0).' x '.(int) ($biaya?->lama_lumsum ?? 0).' Hari )', 'amount' => $biaya?->total_lumsum ?? 0],
        ['label' => 'Biaya Taxi', 'formula' => null, 'amount' => $biaya?->total_taxi ?? 0],
        ['label' => 'Representatif', 'formula' => '( Rp '.$formatMoney($biaya?->representatif ?? 0).' x '.(int) ($biaya?->lama_representatif ?? 0).' Hari )', 'amount' => $biaya?->total_representatif ?? 0],
    ];
@endphp

<section class="receipt-box">
    <table class="receipt-head">
        <tr>
            <td class="label">Sudah terima dari</td>
            <td class="colon">:</td>
            <td>{{ $settings['kwitansi_terima_dari'] }}</td>
        </tr>
        <tr>
            <td class="label">Jumlah Uang</td>
            <td class="colon">:</td>
            <td><strong>Rp <span class="amount-inline">{{ number_format($nilai, 0, ',', '.') }}</span></strong></td>
        </tr>
        <tr>
            <td class="label">Terbilang</td>
            <td class="colon">:</td>
            <td><strong>{{ ucwords($terbilang) }}</strong></td>
        </tr>
        <tr>
            <td class="label">Untuk Pembayaran</td>
            <td class="colon">:</td>
            <td class="rich-text">{!! $teksPembayaran !!}</td>
        </tr>
    </table>

    <table class="person-block">
        <tr><td class="person-label">Nama</td><td class="colon">:</td><td><strong>{{ strtoupper($sppd->pegawai?->nama) }}</strong></td></tr>
        <tr><td class="person-label">NIP</td><td class="colon">:</td><td><strong>{{ $sppd->pegawai?->nip }}</strong></td></tr>
        <tr><td class="person-label">Jabatan</td><td class="colon">:</td><td><strong>{{ strtoupper($sppd->pegawai?->jabatan) }}</strong></td></tr>
    </table>

    <div class="section-caption">Dengan rincian perjalanan sebagai berikut :</div>

    <table class="detail-lines">
        @foreach($rincian as $row)
            <tr>
                <td class="idx">{{ $loop->iteration }}.</td>
                <td class="item">{{ $row['label'] }}</td>
                <td class="formula">{{ $row['formula'] ?: '' }}</td>
                <td class="rp">Rp</td>
                <td class="money">{{ (float) $row['amount'] > 0 ? $formatMoney($row['amount']) : '-' }}</td>
            </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3"></td>
            <td class="total-label">Jumlah&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rp</td>
            <td class="money">{{ $formatMoney($nilai) }}</td>
        </tr>
    </table>

    <div class="receiver-sign">
        <div>{{ $settings['kota_terbit'] }}, {{ $tanggalKwitansi->translatedFormat('d F Y') }}</div>
        <div>Yang Menerima</div>
        <br><br><br>
        <div class="sign-name">{{ strtoupper($sppd->pegawai?->nama) }}</div>
    </div>

    <table class="bottom-sign">
        <tr>
            <td>
                <div>Mengetahui :</div>
                <div>{{ $settings['jabatan_penandatangan'] }}</div>
                <div>Provinsi Papua Tengah</div>
                <br><br><br>
                <div class="sign-name">{{ $settings['nama_penandatangan'] }}</div>
                <div>NIP. {{ $settings['nip_penandatangan'] }}</div>
            </td>
            <td>
                <div>{{ $settings['jabatan_bendahara'] }}</div>
                <br><br><br><br>
                <div class="sign-name">{{ $settings['nama_bendahara'] }}</div>
                <div>NIP. {{ $settings['nip_bendahara'] }}</div>
            </td>
        </tr>
    </table>
</section>
