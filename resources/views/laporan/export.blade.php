<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>NAMA</th>
            <th>NO. SPPD</th>
            <th>NIP</th>
            <th>JABATAN</th>
            <th>PANGKAT/GOLONGAN</th>
            <th>TANGGAL SPPD</th>
            <th>TANGGAL BERANGKAT</th>
            <th>TANGGAL KEMBALI</th>
            <th>LAMA PENUGASAN</th>
            <th>TUJUAN</th>
            <th>KEPERLUAN 1</th>
            <th>KEPERLUAN 2</th>
            <th>HARGA TIKET PERGI</th>
            <th>HARGA TIKET PULANG</th>
            <th>LAMA MENGINAP</th>
            <th>HARGA HOTEL/PENGINAPAN</th>
            <th>TOTAL PENGINAPAN</th>
            <th>LAMA LUMSUM</th>
            <th>UANG HARIAN/ LUMPSUM</th>
            <th>TOTAL LUMSUM</th>
            <th>TAXI PERGI</th>
            <th>TAXI PULANG</th>
            <th>TOTAL TAXI</th>
            <th>LAMA REPRESENTATIF</th>
            <th>REPRESENTATIF</th>
            <th>TOTAL REPRESENTATIF</th>
            <th>NILAI TOTAL</th>
            <th>TANGGAL KWITANSI</th>
            <th>NAMA HOTEL</th>
            <th>JENIS TRANSPORTASI</th>
            <th>NAMA MASKAPAI PERGI</th>
            <th>NOMOR TIKET PERGI</th>
            <th>KODE BOOKING PERGI</th>
            <th>NAMA MASKAPAI PULANG</th>
            <th>NOMOR TIKET PULANG</th>
            <th>KODE BOOKING PULANG</th>
            <th>SUB KEGIATAN</th>
            <th>SUMBER DANA</th>
            <th>PPTK</th>
            <th>NOMOR SPM</th>
            <th>NOMOR SP2D</th>
            <th>KODE SPPD DEPAN</th>
            <th>KODE SPPD BELAKANG</th>
            <th>KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
    @foreach($sppds as $sppd)
        @php
            $biaya = $sppd->biaya;
            $lamaPenugasan = $sppd->tanggal_berangkat && $sppd->tanggal_kembali
                ? $sppd->tanggal_berangkat->diffInDays($sppd->tanggal_kembali) + 1
                : null;
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $sppd->pegawai?->nama }}</td>
            <td>{{ $sppd->nomor_sppd }}</td>
            <td>{{ $sppd->pegawai?->nip }}</td>
            <td>{{ $sppd->pegawai?->jabatan }}</td>
            <td>{{ trim(($sppd->pegawai?->pangkat ?: '').'/'.($sppd->pegawai?->golongan ?: ''), '/') }}</td>
            <td>{{ $sppd->tanggal_sppd?->format('Y-m-d') }}</td>
            <td>{{ $sppd->tanggal_berangkat?->format('Y-m-d') }}</td>
            <td>{{ $sppd->tanggal_kembali?->format('Y-m-d') }}</td>
            <td>{{ $lamaPenugasan }}</td>
            <td>{{ $sppd->tempat_tujuan }}</td>
            <td>{{ $biaya?->keperluan_1 }}</td>
            <td>{{ $biaya?->keperluan_2 }}</td>
            <td>{{ $biaya?->harga_tiket_pergi ?? 0 }}</td>
            <td>{{ $biaya?->harga_tiket_pulang ?? 0 }}</td>
            <td>{{ $biaya?->lama_menginap ?? 0 }}</td>
            <td>{{ $biaya?->harga_hotel_penginapan ?? 0 }}</td>
            <td>{{ $biaya?->total_penginapan ?? 0 }}</td>
            <td>{{ $biaya?->lama_lumsum ?? 0 }}</td>
            <td>{{ $biaya?->uang_harian_lumsum ?? 0 }}</td>
            <td>{{ $biaya?->total_lumsum ?? 0 }}</td>
            <td>{{ $biaya?->taxi_pergi ?? 0 }}</td>
            <td>{{ $biaya?->taxi_pulang ?? 0 }}</td>
            <td>{{ $biaya?->total_taxi ?? 0 }}</td>
            <td>{{ $biaya?->lama_representatif ?? 0 }}</td>
            <td>{{ $biaya?->representatif ?? 0 }}</td>
            <td>{{ $biaya?->total_representatif ?? 0 }}</td>
            <td>{{ $biaya?->nilai_total ?? $biaya?->total_biaya ?? 0 }}</td>
            <td>{{ $biaya?->tanggal_kwitansi?->format('Y-m-d') }}</td>
            <td>{{ $biaya?->nama_hotel }}</td>
            <td>{{ $biaya?->jenis_transportasi }}</td>
            <td>{{ $biaya?->nama_maskapai_pergi }}</td>
            <td>{{ $biaya?->nomor_tiket_pergi }}</td>
            <td>{{ $biaya?->kode_booking_pergi }}</td>
            <td>{{ $biaya?->nama_maskapai_pulang }}</td>
            <td>{{ $biaya?->nomor_tiket_pulang }}</td>
            <td>{{ $biaya?->kode_booking_pulang }}</td>
            <td>{{ $biaya?->sub_kegiatan }}</td>
            <td>{{ $biaya?->sumber_dana }}</td>
            <td>{{ $biaya?->pptk }}</td>
            <td>{{ $biaya?->nomor_spm }}</td>
            <td>{{ $biaya?->nomor_sp2d }}</td>
            <td>{{ $biaya?->kode_sppd_depan }}</td>
            <td>{{ $biaya?->kode_sppd_belakang }}</td>
            <td>{{ $biaya?->keterangan }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
