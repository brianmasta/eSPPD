@extends('layouts.app', ['title' => 'Rincian Biaya Detail'])

@section('content')
@php
    $biaya = $sppd->biaya;
    $value = fn ($field, $default = 0) => old($field, $biaya?->{$field} ?? $default);
    $text = fn ($field) => old($field, $biaya?->{$field});
@endphp

<form class="page-card p-3" method="post" action="{{ route('sppd.biaya.update', $sppd) }}" id="biaya-form">
    @csrf
    @method('put')

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">{{ $sppd->nomor_sppd }}</h2>
            <div class="text-secondary">{{ $sppd->pegawai?->nama }} - {{ $sppd->pegawai?->nip }} - {{ $sppd->tempat_tujuan }}</div>
        </div>
        <span class="badge text-bg-secondary">{{ $biaya?->status_verifikasi ? ucwords($biaya->status_verifikasi) : 'Draft' }}</span>
    </div>

    <div class="border rounded p-3 mb-3 bg-light">
        <div class="row g-3">
            <div class="col-md-3"><strong>Jabatan</strong><div>{{ $sppd->pegawai?->jabatan }}</div></div>
            <div class="col-md-3"><strong>Pangkat/Golongan</strong><div>{{ $sppd->pegawai?->pangkat }} / {{ $sppd->pegawai?->golongan }}</div></div>
            <div class="col-md-3"><strong>Tanggal Berangkat</strong><div>{{ $sppd->tanggal_berangkat?->format('d/m/Y') }}</div></div>
            <div class="col-md-3"><strong>Tanggal Kembali</strong><div>{{ $sppd->tanggal_kembali?->format('d/m/Y') }}</div></div>
        </div>
    </div>

    @if(($standarBiayas ?? collect())->isNotEmpty())
        <div class="border rounded p-3 mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Pakai Master Standar Biaya</label>
                    <select class="form-select" id="standar-biaya-select">
                        <option value="">Pilih standar biaya</option>
                        @foreach($standarBiayas as $standar)
                            <option value="{{ $standar->id }}"
                                data-tiket-pergi="{{ $standar->tiket_pergi }}"
                                data-tiket-pulang="{{ $standar->tiket_pulang }}"
                                data-hotel="{{ $standar->hotel }}"
                                data-uang-harian="{{ $standar->uang_harian }}"
                                data-taxi-pergi="{{ $standar->taxi_pergi }}"
                                data-taxi-pulang="{{ $standar->taxi_pulang }}"
                                data-representatif="{{ $standar->representatif }}"
                                data-sumber-dana="{{ $standar->sumber_dana }}"
                                data-sub-kegiatan="{{ $standar->sub_kegiatan }}">
                                {{ $standar->tujuan }} - {{ $standar->kategori }} ({{ $standar->provinsi ?: 'Umum' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-outline-info w-100" type="button" id="apply-standar-biaya">Terapkan ke Form</button>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="border rounded p-3 h-100">
                <h3 class="h6 mb-3">Tiket / Transportasi</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Harga Tiket Pergi</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="harga_tiket_pergi" value="{{ $value('harga_tiket_pergi') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga Tiket Pulang</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="harga_tiket_pulang" value="{{ $value('harga_tiket_pulang') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Transportasi</label>
                        <input class="form-control" name="jenis_transportasi" value="{{ $text('jenis_transportasi') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Maskapai Pergi</label>
                        <input class="form-control" name="nama_maskapai_pergi" value="{{ $text('nama_maskapai_pergi') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Maskapai Pulang</label>
                        <input class="form-control" name="nama_maskapai_pulang" value="{{ $text('nama_maskapai_pulang') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nomor Tiket Pergi</label>
                        <input class="form-control" name="nomor_tiket_pergi" value="{{ $text('nomor_tiket_pergi') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Booking Pergi</label>
                        <input class="form-control" name="kode_booking_pergi" value="{{ $text('kode_booking_pergi') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nomor Tiket Pulang</label>
                        <input class="form-control" name="nomor_tiket_pulang" value="{{ $text('nomor_tiket_pulang') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Booking Pulang</label>
                        <input class="form-control" name="kode_booking_pulang" value="{{ $text('kode_booking_pulang') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="border rounded p-3 h-100 bg-light">
                <h3 class="h6 mb-3">Ringkasan Realtime</h3>
                <div class="d-grid gap-2 small">
                    <div class="d-flex justify-content-between"><span>Tiket</span><strong id="total-tiket">Rp 0</strong></div>
                    <div class="d-flex justify-content-between"><span>Hotel</span><strong id="total-hotel">Rp 0</strong></div>
                    <div class="d-flex justify-content-between"><span>Lumpsum</span><strong id="total-lumsum">Rp 0</strong></div>
                    <div class="d-flex justify-content-between"><span>Taxi</span><strong id="total-taxi">Rp 0</strong></div>
                    <div class="d-flex justify-content-between"><span>Representatif</span><strong id="total-representatif">Rp 0</strong></div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between fs-6"><span>Total</span><strong id="nilai-total">Rp 0</strong></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="border rounded p-3 h-100">
                <h3 class="h6 mb-3">Hotel / Penginapan</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lama Menginap</label>
                        <input class="form-control calc-input" type="number" min="0" step="1" name="lama_menginap" value="{{ $value('lama_menginap') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga Hotel/Penginapan</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="harga_hotel_penginapan" value="{{ $value('harga_hotel_penginapan') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nama Hotel</label>
                        <input class="form-control" name="nama_hotel" value="{{ $text('nama_hotel') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="border rounded p-3 h-100">
                <h3 class="h6 mb-3">Uang Harian / Lumpsum</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lama Lumpsum</label>
                        <input class="form-control calc-input" type="number" min="0" step="1" name="lama_lumsum" value="{{ $value('lama_lumsum') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Uang Harian/Lumpsum</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="uang_harian_lumsum" value="{{ $value('uang_harian_lumsum') }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="border rounded p-3 h-100">
                <h3 class="h6 mb-3">Taxi</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Taxi Pergi</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="taxi_pergi" value="{{ $value('taxi_pergi') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Taxi Pulang</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="taxi_pulang" value="{{ $value('taxi_pulang') }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="border rounded p-3 h-100">
                <h3 class="h6 mb-3">Representatif</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lama Representatif</label>
                        <input class="form-control calc-input" type="number" min="0" step="1" name="lama_representatif" value="{{ $value('lama_representatif') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Representatif</label>
                        <input class="form-control calc-input" type="number" min="0" step="1000" name="representatif" value="{{ $value('representatif') }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="border rounded p-3">
                <h3 class="h6 mb-3">Keperluan dan Pembayaran</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Kwitansi</label>
                        <input class="form-control" type="date" name="tanggal_kwitansi" value="{{ old('tanggal_kwitansi', optional($biaya?->tanggal_kwitansi)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Keperluan 1</label>
                        <input class="form-control" name="keperluan_1" value="{{ $text('keperluan_1') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Keperluan 2</label>
                        <input class="form-control" name="keperluan_2" value="{{ $text('keperluan_2') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sub Kegiatan</label>
                        <input class="form-control" name="sub_kegiatan" value="{{ $text('sub_kegiatan') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sumber Dana</label>
                        <input class="form-control" name="sumber_dana" value="{{ $text('sumber_dana') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PPTK</label>
                        <input class="form-control" name="pptk" value="{{ $text('pptk') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="3">{{ old('keterangan', $biaya?->keterangan) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-4 mb-0">
        Total berubah realtime saat angka diisi. Saat disimpan, sistem tetap menghitung ulang di server.
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-send"></i> Simpan & Ajukan</button>
        <a class="btn btn-light" href="{{ route('sppd.show', $sppd) }}">Batal</a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('biaya-form');
    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });
    const valueOf = (name) => Number(form.elements[name]?.value || 0);
    const setText = (id, value) => {
        document.getElementById(id).textContent = rupiah.format(value);
    };
    const calculate = () => {
        const tiket = valueOf('harga_tiket_pergi') + valueOf('harga_tiket_pulang');
        const hotel = valueOf('lama_menginap') * valueOf('harga_hotel_penginapan');
        const lumsum = valueOf('lama_lumsum') * valueOf('uang_harian_lumsum');
        const taxi = valueOf('taxi_pergi') + valueOf('taxi_pulang');
        const representatif = valueOf('lama_representatif') * valueOf('representatif');
        const total = tiket + hotel + lumsum + taxi + representatif;

        setText('total-tiket', tiket);
        setText('total-hotel', hotel);
        setText('total-lumsum', lumsum);
        setText('total-taxi', taxi);
        setText('total-representatif', representatif);
        setText('nilai-total', total);
    };

    form.querySelectorAll('.calc-input').forEach((input) => {
        input.addEventListener('input', calculate);
    });

    document.getElementById('apply-standar-biaya')?.addEventListener('click', () => {
        const option = document.getElementById('standar-biaya-select')?.selectedOptions[0];
        if (!option?.value) return;

        const setValue = (name, value) => {
            if (form.elements[name] && value !== undefined) {
                form.elements[name].value = value || 0;
            }
        };

        setValue('harga_tiket_pergi', option.dataset.tiketPergi);
        setValue('harga_tiket_pulang', option.dataset.tiketPulang);
        setValue('harga_hotel_penginapan', option.dataset.hotel);
        setValue('uang_harian_lumsum', option.dataset.uangHarian);
        setValue('taxi_pergi', option.dataset.taxiPergi);
        setValue('taxi_pulang', option.dataset.taxiPulang);
        setValue('representatif', option.dataset.representatif);
        if (form.elements.sumber_dana && option.dataset.sumberDana) form.elements.sumber_dana.value = option.dataset.sumberDana;
        if (form.elements.sub_kegiatan && option.dataset.subKegiatan) form.elements.sub_kegiatan.value = option.dataset.subKegiatan;
        calculate();
    });
    calculate();
});
</script>
@endsection
