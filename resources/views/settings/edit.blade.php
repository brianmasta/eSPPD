@extends('layouts.app', ['title' => 'Pengaturan Sistem'])

@section('content')
@php
    $placeholderUmum = '<code>{nama_pemerintah}</code>, <code>{nama_instansi}</code>, <code>{alamat_instansi}</code>, <code>{kota_terbit}</code>, <code>{nama_penandatangan}</code>, <code>{nip_penandatangan}</code>, <code>{jabatan_penandatangan}</code>';
    $placeholderSpt = '<code>{kop_surat}</code>, <code>{judul_surat_tugas}</code>, <code>{nomor_surat}</code>, <code>{tanggal_surat}</code>, <code>{maksud}</code>, <code>{tujuan}</code>, <code>{tempat_berangkat}</code>, <code>{tanggal_berangkat}</code>, <code>{tanggal_kembali}</code>, <code>{nama_pegawai}</code>, <code>{nip}</code>, <code>{jabatan_pegawai}</code>, <code>{unit_kerja}</code>, <code>{tabel_pegawai}</code>, <code>{qr_validasi}</code>, <code>{tanda_tangan_penandatangan}</code>';
    $placeholderSppd = '<code>{kop_surat}</code>, <code>{judul_sppd}</code>, <code>{nomor_sppd}</code>, <code>{tanggal_sppd}</code>, <code>{lama_penugasan}</code>, <code>{alat_angkut}</code>, <code>{tabel_sppd}</code>, <code>{catatan_perjalanan}</code>, <code>{tanda_tangan_penandatangan_atas}</code>';
    $placeholderKwitansi = '<code>{kop_surat}</code>, <code>{kwitansi_terima_dari}</code>, <code>{jumlah_uang}</code>, <code>{terbilang}</code>, <code>{teks_pembayaran_kwitansi}</code>, <code>{nama_pegawai_upper}</code>, <code>{jabatan_pegawai_upper}</code>, <code>{biaya_tiket_pergi}</code>, <code>{biaya_tiket_pulang}</code>, <code>{formula_penginapan}</code>, <code>{biaya_penginapan}</code>, <code>{formula_lumsum}</code>, <code>{biaya_lumsum}</code>, <code>{biaya_taxi}</code>, <code>{formula_representatif}</code>, <code>{biaya_representatif}</code>, <code>{nilai_total}</code>, <code>{tanggal_kwitansi_panjang}</code>, <code>{jabatan_bendahara}</code>, <code>{nama_bendahara}</code>, <code>{nip_bendahara}</code>';
@endphp

<form class="page-card p-3" method="post" action="{{ route('settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('put')

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Pengaturan Sistem</h2>
            <div class="text-secondary small">Atur profil, nomor dokumen, format cetak, dan template surat.</div>
        </div>
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan</button>
    </div>

    <ul class="nav nav-tabs" id="settings-tabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-profil" type="button" role="tab">Profil</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-surat" type="button" role="tab">Surat & Nomor</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-format" type="button" role="tab">Format Penuh</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-cetak" type="button" role="tab">Cetak & Posisi</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kwitansi" type="button" role="tab">Kwitansi</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-upload" type="button" role="tab">Upload</button></li>
    </ul>

    <div class="tab-content pt-3">
        <div class="tab-pane fade show active" id="tab-profil" role="tabpanel">
            <h3 class="h6">Profil Instansi</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Pemerintah</label>
                    <input class="form-control" name="nama_pemerintah" value="{{ old('nama_pemerintah', $settings['nama_pemerintah']) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Instansi</label>
                    <input class="form-control" name="nama_instansi" value="{{ old('nama_instansi', $settings['nama_instansi']) }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Alamat Instansi</label>
                    <input class="form-control" name="alamat_instansi" value="{{ old('alamat_instansi', $settings['alamat_instansi']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kota Terbit Dokumen</label>
                    <input class="form-control" name="kota_terbit" value="{{ old('kota_terbit', $settings['kota_terbit']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Logo Instansi</label>
                    <input class="form-control" type="file" name="logo_instansi" accept="image/png,image/jpeg">
                    <div class="form-text">PNG/JPG maksimal 2 MB.</div>
                </div>
                <div class="col-md-8">
                    @if($settings['logo_instansi'])
                        <div class="border rounded p-2 d-inline-block bg-light">
                            <img src="{{ asset('storage/'.$settings['logo_instansi']) }}" alt="Logo instansi" style="max-height:80px;max-width:180px;">
                        </div>
                    @else
                        <div class="text-secondary small mt-4">Belum ada logo. PDF akan menampilkan kotak LOGO.</div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kop Surat Jadi</label>
                    <input class="form-control" type="file" name="kop_surat_jadi" accept="image/png,image/jpeg">
                    <div class="form-text">Upload gambar kop surat utuh. PNG/JPG maksimal 4 MB.</div>
                </div>
                <div class="col-md-8">
                    @if($settings['kop_surat_jadi'])
                        <div class="border rounded p-2 d-inline-block bg-light">
                            <img src="{{ asset('storage/'.$settings['kop_surat_jadi']) }}" alt="Kop surat jadi" style="max-height:110px;max-width:100%;">
                        </div>
                    @else
                        <div class="text-secondary small mt-4">Belum ada kop surat jadi. Sistem memakai kop otomatis dari profil instansi.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-surat" role="tabpanel">
            <h3 class="h6">Format Nomor</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Instansi</label>
                    <input class="form-control" name="kode_instansi" value="{{ old('kode_instansi', $settings['kode_instansi']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Format Surat Tugas</label>
                    <input class="form-control" name="format_surat_tugas" value="{{ old('format_surat_tugas', $settings['format_surat_tugas']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Format SPPD</label>
                    <input class="form-control" name="format_sppd" value="{{ old('format_sppd', $settings['format_sppd']) }}" required>
                </div>
            </div>

            <h3 class="h6 mt-4">Pejabat Penandatangan</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Jabatan</label>
                    <input class="form-control" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $settings['jabatan_penandatangan']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama</label>
                    <input class="form-control" name="nama_penandatangan" value="{{ old('nama_penandatangan', $settings['nama_penandatangan']) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIP</label>
                    <input class="form-control" name="nip_penandatangan" value="{{ old('nip_penandatangan', $settings['nip_penandatangan']) }}" required>
                </div>
            </div>
            <div class="alert alert-info mt-4 mb-0">Judul, kalimat pembuka, kalimat penugasan, penutup, teks pemeriksaan, dan perhatian SPPD sekarang diedit dari tab <strong>Format Penuh</strong>.</div>
        </div>

        <div class="tab-pane fade" id="tab-format" role="tabpanel">
            <div class="alert alert-light border">
                Semua judul dan isi surat diedit langsung di sini. Placeholder khusus akan otomatis diganti saat PDF dibuat.
            </div>
            <div class="mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <label class="form-label mb-0">Format Penuh SPT</label>
                    <button class="btn btn-outline-success btn-sm preview-button" type="submit" formtarget="_blank" formaction="{{ route('settings.preview', 'surat-tugas') }}">
                        <i class="bi bi-eye"></i> Review SPT
                    </button>
                </div>
                <div class="form-text mb-2">Placeholder: {!! $placeholderUmum !!}, {!! $placeholderSpt !!}</div>
                <textarea class="form-control wysiwyg-full" name="template_surat_tugas" rows="12" required>{{ old('template_surat_tugas', $settings['template_surat_tugas']) }}</textarea>
            </div>
            <div class="mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <label class="form-label mb-0">Format Penuh SPPD</label>
                    <button class="btn btn-outline-success btn-sm preview-button" type="submit" formtarget="_blank" formaction="{{ route('settings.preview', 'sppd') }}">
                        <i class="bi bi-eye"></i> Review SPPD
                    </button>
                </div>
                <div class="form-text mb-2">Placeholder: {!! $placeholderUmum !!}, {!! $placeholderSppd !!}, <code>{maksud}</code>, <code>{tujuan}</code>, <code>{nama_pegawai}</code>, <code>{nip}</code>.</div>
                <textarea class="form-control wysiwyg-full" name="template_sppd" rows="12" required>{{ old('template_sppd', $settings['template_sppd']) }}</textarea>
            </div>
            <div class="mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <label class="form-label mb-0">Format Penuh Kwitansi</label>
                    <button class="btn btn-outline-success btn-sm preview-button" type="submit" formtarget="_blank" formaction="{{ route('settings.preview', 'kwitansi') }}">
                        <i class="bi bi-eye"></i> Review Kwitansi
                    </button>
                </div>
                <div class="form-text mb-2">Placeholder: {!! $placeholderUmum !!}, {!! $placeholderSppd !!}, {!! $placeholderKwitansi !!}</div>
                <textarea class="form-control wysiwyg-full" name="template_kwitansi" rows="10" required>{{ old('template_kwitansi', $settings['template_kwitansi']) }}</textarea>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-cetak" role="tabpanel">
            <h3 class="h6">Kop dan Posisi Cetak</h3>
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Margin Atas (mm)</label><input class="form-control" type="number" step="0.5" name="margin_atas_mm" value="{{ old('margin_atas_mm', $settings['margin_atas_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Margin Kanan (mm)</label><input class="form-control" type="number" step="0.5" name="margin_kanan_mm" value="{{ old('margin_kanan_mm', $settings['margin_kanan_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Margin Bawah (mm)</label><input class="form-control" type="number" step="0.5" name="margin_bawah_mm" value="{{ old('margin_bawah_mm', $settings['margin_bawah_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Margin Kiri (mm)</label><input class="form-control" type="number" step="0.5" name="margin_kiri_mm" value="{{ old('margin_kiri_mm', $settings['margin_kiri_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Logo dari Kiri (mm)</label><input class="form-control" type="number" step="0.5" name="kop_logo_kiri_mm" value="{{ old('kop_logo_kiri_mm', $settings['kop_logo_kiri_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Logo dari Atas (mm)</label><input class="form-control" type="number" step="0.5" name="kop_logo_atas_mm" value="{{ old('kop_logo_atas_mm', $settings['kop_logo_atas_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Lebar Logo (mm)</label><input class="form-control" type="number" step="0.5" name="kop_logo_lebar_mm" value="{{ old('kop_logo_lebar_mm', $settings['kop_logo_lebar_mm']) }}" required></div>
                <div class="col-md-3"><label class="form-label">Tebal Garis Kop (px)</label><input class="form-control" type="number" step="1" name="kop_garis_px" value="{{ old('kop_garis_px', $settings['kop_garis_px']) }}" required></div>
                <div class="col-md-4"><label class="form-label">Font Nama Pemerintah (pt)</label><input class="form-control" type="number" step="0.5" name="kop_font_pemerintah_pt" value="{{ old('kop_font_pemerintah_pt', $settings['kop_font_pemerintah_pt']) }}" required></div>
                <div class="col-md-4"><label class="form-label">Font Nama Instansi (pt)</label><input class="form-control" type="number" step="0.5" name="kop_font_instansi_pt" value="{{ old('kop_font_instansi_pt', $settings['kop_font_instansi_pt']) }}" required></div>
                <div class="col-md-4"><label class="form-label">Font Alamat (pt)</label><input class="form-control" type="number" step="0.5" name="kop_font_alamat_pt" value="{{ old('kop_font_alamat_pt', $settings['kop_font_alamat_pt']) }}" required></div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-kwitansi" role="tabpanel">
            <h3 class="h6">Bendahara Kwitansi</h3>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Jabatan Bendahara</label><input class="form-control" name="jabatan_bendahara" value="{{ old('jabatan_bendahara', $settings['jabatan_bendahara']) }}" required></div>
                <div class="col-md-4"><label class="form-label">Nama Bendahara</label><input class="form-control" name="nama_bendahara" value="{{ old('nama_bendahara', $settings['nama_bendahara']) }}" required></div>
                <div class="col-md-4"><label class="form-label">NIP Bendahara</label><input class="form-control" name="nip_bendahara" value="{{ old('nip_bendahara', $settings['nip_bendahara']) }}" required></div>
            </div>
            <div class="alert alert-info mt-4 mb-0">Judul, pihak penerima dari bendahara, dan teks pembayaran kwitansi diedit dari tab <strong>Format Penuh</strong>.</div>
        </div>

        <div class="tab-pane fade" id="tab-upload" role="tabpanel">
            <h3 class="h6">Upload</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Batas Ukuran Upload (MB)</label>
                    <input class="form-control" type="number" min="1" max="100" name="batas_upload_mb" value="{{ old('batas_upload_mb', $settings['batas_upload_mb']) }}" required>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-info text-white" type="submit"><i class="bi bi-save"></i> Simpan Pengaturan</button>
        <a class="btn btn-light" href="{{ route('dashboard') }}">Batal</a>
    </div>

    <input type="hidden" name="judul_surat_tugas" value="{{ old('judul_surat_tugas', $settings['judul_surat_tugas']) }}">
    <input type="hidden" name="teks_pembuka_surat_tugas" value="{{ old('teks_pembuka_surat_tugas', $settings['teks_pembuka_surat_tugas']) }}">
    <input type="hidden" name="teks_perintah_surat_tugas" value="{{ old('teks_perintah_surat_tugas', $settings['teks_perintah_surat_tugas']) }}">
    <input type="hidden" name="teks_penutup_surat_tugas" value="{{ old('teks_penutup_surat_tugas', $settings['teks_penutup_surat_tugas']) }}">
    <input type="hidden" name="judul_sppd" value="{{ old('judul_sppd', $settings['judul_sppd']) }}">
    <input type="hidden" name="teks_pemeriksaan_sppd" value="{{ old('teks_pemeriksaan_sppd', $settings['teks_pemeriksaan_sppd']) }}">
    <input type="hidden" name="teks_perhatian_sppd" value="{{ old('teks_perhatian_sppd', $settings['teks_perhatian_sppd']) }}">
    <input type="hidden" name="judul_kwitansi" value="{{ old('judul_kwitansi', $settings['judul_kwitansi']) }}">
    <input type="hidden" name="kwitansi_terima_dari" value="{{ old('kwitansi_terima_dari', $settings['kwitansi_terima_dari']) }}">
    <input type="hidden" name="kwitansi_teks_pembayaran" value="{{ old('kwitansi_teks_pembayaran', $settings['kwitansi_teks_pembayaran']) }}">
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.tinymce) {
        return;
    }

    const commonOptions = {
        license_key: 'gpl',
        menubar: false,
        branding: false,
        plugins: 'lists table code',
        toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | table | removeformat | code',
        block_formats: 'Paragraf=p;Judul 1=h1;Judul 2=h2;Judul 3=h3',
        valid_elements: 'p[style],br,strong/b,em/i,u,ul,ol,li,div[style],span[style],table[style],thead,tbody,tr,td[style|colspan|rowspan],th[style|colspan|rowspan],h1[style],h2[style],h3[style],h4[style],hr',
        content_style: 'body{font-family:Arial,sans-serif;font-size:12pt;line-height:1.35;} p{margin:0 0 8px;} table{border-collapse:collapse;width:100%;} td,th{vertical-align:top;}',
        setup: function (editor) {
            editor.on('change keyup', function () {
                editor.save();
            });
        }
    };

    tinymce.init({
        ...commonOptions,
        selector: 'textarea.wysiwyg-template',
        height: 180,
        paste_as_text: true
    });

    tinymce.init({
        ...commonOptions,
        selector: 'textarea.wysiwyg-full',
        height: 420,
        paste_as_text: false
    });

    document.querySelectorAll('.preview-button').forEach(function (button) {
        button.addEventListener('click', function () {
            if (window.tinymce) {
                window.tinymce.triggerSave();
            }
        });
    });
});
</script>
@endpush
