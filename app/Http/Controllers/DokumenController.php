<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\SystemSetting;
use App\Models\SuratTugas;
use App\Services\DocumentTemplateService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;

class DokumenController extends Controller
{
    public function suratTugasReview(SuratTugas $suratTugas)
    {
        abort_unless($suratTugas->status === 'disetujui_pimpinan', 403, 'Review tersedia setelah surat tugas disetujui.');
        abort_unless(! auth()->user()->hasRole('pegawai') || $suratTugas->pegawais()->whereKey(auth()->user()->pegawai_id)->exists(), 403);

        return view('dokumen.review', [
            'title' => 'Review dan Cetak SPT',
            'pdfUrl' => route('dokumen.surat-tugas', $suratTugas),
            'backUrl' => route('surat-tugas.show', $suratTugas),
        ]);
    }

    public function suratTugas(SuratTugas $suratTugas, QrCodeService $qrCode, DocumentTemplateService $templateService)
    {
        abort_unless($suratTugas->status === 'disetujui_pimpinan', 403, 'PDF tersedia setelah surat tugas disetujui.');
        abort_unless(! auth()->user()->hasRole('pegawai') || $suratTugas->pegawais()->whereKey(auth()->user()->pegawai_id)->exists(), 403);

        $suratTugas->load('pegawais');
        $qr = $qrCode->dataUri(route('validasi.surat-tugas', $suratTugas));
        $settings = SystemSetting::allSettings();
        $logoDataUri = $this->logoDataUri($settings['logo_instansi'] ?? null);
        $kopDataUri = $this->logoDataUri($settings['kop_surat_jadi'] ?? null);
        $template = [
            'judul' => $templateService->suratTugas($settings['judul_surat_tugas'], $suratTugas, $settings),
            'pembuka' => $templateService->suratTugas($settings['teks_pembuka_surat_tugas'], $suratTugas, $settings, true),
            'perintah' => $templateService->suratTugas($settings['teks_perintah_surat_tugas'], $suratTugas, $settings, true),
            'penutup' => $templateService->suratTugas($settings['teks_penutup_surat_tugas'], $suratTugas, $settings, true),
        ];

        if (trim($settings['template_surat_tugas'] ?? '') !== '') {
            return Pdf::loadView('pdf.template', [
                'settings' => $settings,
                'html' => $this->renderSuratTugasFullTemplate($suratTugas, $settings, $logoDataUri, $kopDataUri, $qr, $templateService),
                'fontSize' => 12,
            ])->setPaper('legal')->stream('surat-tugas-'.$suratTugas->id.'.pdf');
        }

        return Pdf::loadView('pdf.surat-tugas', compact('suratTugas', 'qr', 'settings', 'logoDataUri', 'template'))
            ->setPaper('legal')
            ->stream('surat-tugas-'.$suratTugas->id.'.pdf');
    }

    public function sppdReview(Sppd $sppd)
    {
        abort_unless(! auth()->user()->hasRole('pegawai') || auth()->user()->pegawai_id === $sppd->pegawai_id, 403);

        return view('dokumen.review', [
            'title' => 'Review dan Cetak SPPD',
            'pdfUrl' => route('dokumen.sppd', $sppd),
            'backUrl' => route('sppd.show', $sppd),
        ]);
    }

    public function sppd(Sppd $sppd, QrCodeService $qrCode, DocumentTemplateService $templateService)
    {
        abort_unless(! auth()->user()->hasRole('pegawai') || auth()->user()->pegawai_id === $sppd->pegawai_id, 403);

        $sppd->load(['pegawai', 'suratTugas', 'biaya']);
        $qr = $qrCode->dataUri(route('validasi.sppd', $sppd));
        $settings = SystemSetting::allSettings();
        $logoDataUri = $this->logoDataUri($settings['logo_instansi'] ?? null);
        $kopDataUri = $this->logoDataUri($settings['kop_surat_jadi'] ?? null);
        $template = [
            'judul' => $templateService->sppd($settings['judul_sppd'], $sppd, $settings),
            'pemeriksaan' => $templateService->sppd($settings['teks_pemeriksaan_sppd'], $sppd, $settings, true),
            'perhatian' => $templateService->sppd($settings['teks_perhatian_sppd'], $sppd, $settings, true),
        ];

        if (trim($settings['template_sppd'] ?? '') !== '') {
            return Pdf::loadView('pdf.template', [
                'settings' => $settings,
                'html' => $this->renderSppdFullTemplate($sppd, $settings, $logoDataUri, $kopDataUri, $template, $templateService),
                'fontSize' => 10,
            ])->setPaper('legal')->stream('sppd-'.$sppd->id.'.pdf');
        }

        return Pdf::loadView('pdf.sppd', compact('sppd', 'qr', 'settings', 'logoDataUri', 'template'))
            ->setPaper('legal')
            ->stream('sppd-'.$sppd->id.'.pdf');
    }

    public function kwitansi(Sppd $sppd, DocumentTemplateService $templateService)
    {
        abort_unless(! auth()->user()->hasRole('pegawai') || auth()->user()->pegawai_id === $sppd->pegawai_id, 403);

        $data = $this->kwitansiData($sppd, $templateService);
        if (trim($data['settings']['template_kwitansi'] ?? '') !== '') {
            $data['fullHtml'] = $this->renderKwitansiFullTemplate($data, $templateService);
        }

        return view('dokumen.kwitansi', $data);
    }

    public function kwitansiPdf(Sppd $sppd, DocumentTemplateService $templateService)
    {
        abort_unless(! auth()->user()->hasRole('pegawai') || auth()->user()->pegawai_id === $sppd->pegawai_id, 403);

        $data = $this->kwitansiData($sppd, $templateService);
        if (trim($data['settings']['template_kwitansi'] ?? '') !== '') {
            return Pdf::loadView('pdf.template', [
                'settings' => $data['settings'],
                'html' => $this->renderKwitansiFullTemplate($data, $templateService),
                'fontSize' => 13,
            ])->setPaper('legal')->stream('kwitansi-'.$sppd->id.'.pdf');
        }

        return Pdf::loadView('pdf.kwitansi', $data)
            ->setPaper('legal')
            ->stream('kwitansi-'.$sppd->id.'.pdf');
    }

    private function kwitansiData(Sppd $sppd, DocumentTemplateService $templateService): array
    {
        $sppd->load(['pegawai', 'suratTugas', 'biaya']);
        $settings = SystemSetting::allSettings();
        $logoDataUri = $this->logoDataUri($settings['logo_instansi'] ?? null);
        $kopDataUri = $this->logoDataUri($settings['kop_surat_jadi'] ?? null);
        $nilai = (float) ($sppd->biaya?->total_biaya ?? 0);

        return [
            'sppd' => $sppd,
            'settings' => $settings,
            'logoDataUri' => $logoDataUri,
            'kopDataUri' => $kopDataUri,
            'nilai' => $nilai,
            'terbilang' => $this->terbilangRupiah($nilai),
            'teksPembayaran' => $templateService->sppd($settings['kwitansi_teks_pembayaran'], $sppd, $settings, true),
        ];
    }

    private function logoDataUri(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $fullPath = storage_path('app/public/'.$path);
        if (! is_file($fullPath)) {
            return null;
        }

        $mime = mime_content_type($fullPath) ?: 'image/png';

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($fullPath));
    }

    private function renderSuratTugasFullTemplate(SuratTugas $suratTugas, array $settings, ?string $logoDataUri, ?string $kopDataUri, string $qr, DocumentTemplateService $templateService): string
    {
        $html = $templateService->suratTugas($settings['template_surat_tugas'], $suratTugas, $settings, true);

        return strtr($html, [
            '{kop_surat}' => $this->kopSuratHtml($settings, $logoDataUri, $kopDataUri),
            '{judul_surat_tugas}' => e($templateService->suratTugas($settings['judul_surat_tugas'], $suratTugas, $settings)),
            '{teks_pembuka_surat_tugas}' => $templateService->suratTugas($settings['teks_pembuka_surat_tugas'], $suratTugas, $settings, true),
            '{teks_perintah_surat_tugas}' => $templateService->suratTugas($settings['teks_perintah_surat_tugas'], $suratTugas, $settings, true),
            '{teks_penutup_surat_tugas}' => $templateService->suratTugas($settings['teks_penutup_surat_tugas'], $suratTugas, $settings, true),
            '{tabel_pegawai}' => $this->tabelPegawaiHtml($suratTugas),
            '{qr_validasi}' => $this->qrHtml($qr),
            '{tanda_tangan_penandatangan}' => $this->tandaTanganHtml($settings, $suratTugas->tanggal_surat),
        ]);
    }

    private function renderSppdFullTemplate(Sppd $sppd, array $settings, ?string $logoDataUri, ?string $kopDataUri, array $template, DocumentTemplateService $templateService): string
    {
        $html = $templateService->sppd($settings['template_sppd'], $sppd, $settings, true);

        return strtr($html, [
            '{kop_surat}' => $this->kopSuratHtml($settings, $logoDataUri, $kopDataUri),
            '{judul_sppd}' => e($templateService->sppd($settings['judul_sppd'], $sppd, $settings)),
            '{tanda_tangan_penandatangan_atas}' => $this->tandaTanganHtml($settings, $sppd->tanggal_sppd, true),
            '{tabel_sppd}' => $this->tabelSppdHtml($sppd, $settings),
            '{catatan_perjalanan}' => $this->catatanPerjalananHtml($settings, $template),
            '{teks_pemeriksaan_sppd}' => $template['pemeriksaan'],
            '{teks_perhatian_sppd}' => $template['perhatian'],
        ]);
    }

    private function renderKwitansiFullTemplate(array $data, DocumentTemplateService $templateService): string
    {
        $sppd = $data['sppd'];
        $biaya = $sppd->biaya;
        $settings = $data['settings'];
        $formatMoney = fn ($value) => (float) $value > 0 ? number_format((float) $value, 2, ',', '.') : '-';
        $tanggalKwitansi = $biaya?->tanggal_kwitansi ?: $sppd->tanggal_sppd ?: now();
        $formulaPenginapan = '( Rp '.$formatMoney($biaya?->harga_hotel_penginapan ?? 0).' x '.(int) ($biaya?->lama_menginap ?? 0).' Hari )';
        $formulaLumsum = '( Rp '.$formatMoney($biaya?->uang_harian_lumsum ?? 0).' x '.(int) ($biaya?->lama_lumsum ?? 0).' Hari )';
        $formulaRepresentatif = '( Rp '.$formatMoney($biaya?->representatif ?? 0).' x '.(int) ($biaya?->lama_representatif ?? 0).' Hari )';
        $lama = $sppd->tanggal_berangkat && $sppd->tanggal_kembali
            ? $sppd->tanggal_berangkat->diffInDays($sppd->tanggal_kembali) + 1
            : null;
        $html = $settings['template_kwitansi'];

        return strtr($html, [
            '{kop_surat}' => $this->kopSuratHtml($settings, $data['logoDataUri'], $data['kopDataUri']),
            '{kwitansi_terima_dari}' => e($settings['kwitansi_terima_dari']),
            '{jumlah_uang}' => number_format($data['nilai'], 0, ',', '.'),
            '{terbilang}' => e(ucwords($data['terbilang'])),
            '{teks_pembayaran_kwitansi}' => $data['teksPembayaran'],
            '{nomor_sppd}' => e($sppd->nomor_sppd),
            '{tanggal_sppd}' => e($sppd->tanggal_sppd?->format('d/m/Y') ?? ''),
            '{maksud}' => e($sppd->maksud_perjalanan),
            '{tujuan}' => e($sppd->tempat_tujuan),
            '{tempat_berangkat}' => e($sppd->tempat_berangkat ?: ''),
            '{tanggal_berangkat}' => e($sppd->tanggal_berangkat?->format('d/m/Y') ?? ''),
            '{tanggal_kembali}' => e($sppd->tanggal_kembali?->format('d/m/Y') ?? ''),
            '{lama_penugasan}' => e($lama ? $lama.' hari' : ''),
            '{alat_angkut}' => e($sppd->alat_angkut),
            '{nama_pegawai}' => e($sppd->pegawai?->nama ?? ''),
            '{nama_pegawai_upper}' => e(strtoupper($sppd->pegawai?->nama ?? '')),
            '{nip}' => e($sppd->pegawai?->nip ?? ''),
            '{jabatan_pegawai}' => e($sppd->pegawai?->jabatan ?? ''),
            '{jabatan_pegawai_upper}' => e(strtoupper($sppd->pegawai?->jabatan ?? '')),
            '{unit_kerja}' => e($sppd->pegawai?->unit_kerja ?? ''),
            '{biaya_tiket_pergi}' => $formatMoney($biaya?->harga_tiket_pergi ?? 0),
            '{biaya_tiket_pulang}' => $formatMoney($biaya?->harga_tiket_pulang ?? 0),
            '{formula_penginapan}' => e($formulaPenginapan),
            '{biaya_penginapan}' => $formatMoney($biaya?->total_penginapan ?? 0),
            '{formula_lumsum}' => e($formulaLumsum),
            '{biaya_lumsum}' => $formatMoney($biaya?->total_lumsum ?? 0),
            '{biaya_taxi}' => $formatMoney($biaya?->total_taxi ?? 0),
            '{formula_representatif}' => e($formulaRepresentatif),
            '{biaya_representatif}' => $formatMoney($biaya?->total_representatif ?? 0),
            '{nilai_total}' => $formatMoney($data['nilai']),
            '{tanggal_kwitansi_panjang}' => e($this->formatTanggalPanjang($tanggalKwitansi)),
            '{nama_pemerintah}' => e($settings['nama_pemerintah']),
            '{nama_instansi}' => e($settings['nama_instansi']),
            '{alamat_instansi}' => e($settings['alamat_instansi']),
            '{kota_terbit}' => e($settings['kota_terbit']),
            '{jabatan_penandatangan}' => e($settings['jabatan_penandatangan']),
            '{nama_penandatangan}' => e($settings['nama_penandatangan']),
            '{nip_penandatangan}' => e($settings['nip_penandatangan']),
            '{jabatan_bendahara}' => e($settings['jabatan_bendahara']),
            '{nama_bendahara}' => e($settings['nama_bendahara']),
            '{nip_bendahara}' => e($settings['nip_bendahara']),
        ]);
    }

    private function kopSuratHtml(array $settings, ?string $logoDataUri, ?string $kopDataUri): string
    {
        if ($kopDataUri) {
            return '<div style="margin-bottom: 20px;"><img src="'.$kopDataUri.'" alt="Kop surat" style="width: 100%; height: auto;"></div>';
        }

        $logo = $logoDataUri ? '<img src="'.$logoDataUri.'" alt="Logo">' : 'LOGO';

        return '<div class="kop"><div class="logo">'.$logo.'</div><div class="prov">'.e($settings['nama_pemerintah']).'</div><div class="instansi">'.e($settings['nama_instansi']).'</div><div class="alamat">'.e($settings['alamat_instansi']).'</div></div>';
    }

    private function tandaTanganHtml(array $settings, mixed $tanggal, bool $top = false): string
    {
        $margin = $top ? 'margin-bottom: 8px;' : '';

        return '<div class="sign-box" style="'.$margin.'"><table style="width: 100%; border-collapse: collapse;"><tr><td style="width: 118px;">Dikeluarkan di</td><td style="width: 10px; text-align: center;">:</td><td>'.e($settings['kota_terbit']).'</td></tr><tr><td>Tanggal</td><td style="text-align: center;">:</td><td>'.$this->formatTanggalPanjang($tanggal).'</td></tr></table><div>'.e($settings['jabatan_penandatangan']).'</div><div>PROVINSI PAPUA TENGAH</div><div class="sign-space"></div><div><strong><u>'.e($settings['nama_penandatangan']).'</u></strong></div><div>NIP '.e($settings['nip_penandatangan']).'</div></div>';
    }

    private function qrHtml(string $qr): string
    {
        return '<div class="qr-box"><img src="'.$qr.'" alt="QR validasi"><div>Scan untuk validasi dokumen.</div></div>';
    }

    private function tabelPegawaiHtml(SuratTugas $suratTugas): string
    {
        $rows = '';
        foreach ($suratTugas->pegawais as $index => $pegawai) {
            $pangkatGolongan = trim(($pegawai->pangkat ?: '').' / '.($pegawai->golongan ?: ''), ' /');
            $rows .= '<tr><td style="text-align: center;">'.($index + 1).'</td><td>'.e($pegawai->nama).'</td><td>'.e($pegawai->nip).'</td><td>'.e($pegawai->jabatan).'</td><td>'.e($pangkatGolongan).'</td></tr>';
        }

        return '<table class="pdf-table" style="margin: 12px 0 18px;"><thead><tr><th style="width: 5%;">No</th><th>Nama</th><th style="width: 21%;">NIP</th><th style="width: 22%;">Jabatan</th><th style="width: 18%;">Pangkat/Gol.</th></tr></thead><tbody>'.$rows.'</tbody></table>';
    }

    private function tabelSppdHtml(Sppd $sppd, array $settings): string
    {
        $lama = $sppd->tanggal_berangkat && $sppd->tanggal_kembali
            ? $sppd->tanggal_berangkat->diffInDays($sppd->tanggal_kembali) + 1
            : null;
        $pangkatGolongan = trim(($sppd->pegawai?->pangkat ?: '').' / '.($sppd->pegawai?->golongan ?: ''), ' /');

        return '<table class="pdf-table"><tr><td style="width: 28px; text-align: center;">1</td><td style="width: 260px;">Pejabat Berwenang yang memberi perintah</td><td>'.e($settings['jabatan_penandatangan']).'</td></tr>'
            .'<tr><td style="text-align: center;">2</td><td>Nama<br>NIP</td><td>'.e($sppd->pegawai?->nama).'<br>'.e($sppd->pegawai?->nip).'</td></tr>'
            .'<tr><td style="text-align: center;">3</td><td>a. Pangkat dan Golongan ruang gaji Menurut PP No. 8 Tahun 2009<br>b. Jabatan / Instansi<br>c. Tingkat Biaya Perjalanan Dinas</td><td>'.e($pangkatGolongan ?: '-').'<br>'.e($sppd->pegawai?->jabatan).' / '.e($sppd->pegawai?->unit_kerja ?: $settings['nama_instansi']).'<br>-</td></tr>'
            .'<tr><td style="text-align: center;">4</td><td>Maksud Perjalanan Dinas</td><td>'.e($sppd->maksud_perjalanan).'</td></tr>'
            .'<tr><td style="text-align: center;">5</td><td>Alat Angkut yang dipergunakan</td><td>'.e($sppd->alat_angkut).'</td></tr>'
            .'<tr><td style="text-align: center;">6</td><td>a. Tempat Berangkat<br>b. Tempat Tujuan</td><td>'.e($sppd->tempat_berangkat ?: '-').'<br>'.e($sppd->tempat_tujuan).'</td></tr>'
            .'<tr><td style="text-align: center;">7</td><td>a. Lamanya Perjalanan Dinas<br>b. Tanggal Berangkat<br>c. Tanggal Harus Kembali/tiba di tempat</td><td>'.e($lama ? $lama.' hari' : '-').'<br>'.$this->formatTanggalPanjang($sppd->tanggal_berangkat).'<br>'.$this->formatTanggalPanjang($sppd->tanggal_kembali).'</td></tr>'
            .'<tr><td style="text-align: center;">8</td><td>Pengikut : Nama</td><td><table><tr><td style="width: 50%;">Tanggal Lahir</td><td>Keterangan</td></tr><tr><td style="height: 22px;">&nbsp;</td><td>&nbsp;</td></tr></table></td></tr>'
            .'<tr><td style="text-align: center;">9</td><td>Pemberian Anggaran<br>a. Instansi<br>b. Mata Anggaran</td><td>'.e($settings['nama_instansi']).'<br>'.e($sppd->biaya?->sumber_dana ?: '-').'</td></tr>'
            .'<tr><td style="text-align: center;">10</td><td>Keterangan lain-lain</td><td>'.e($sppd->biaya?->keterangan ?: '-').'</td></tr></table>';
    }

    private function catatanPerjalananHtml(array $settings, array $template): string
    {
        $rows = '<tr><td style="width: 50%;">&nbsp;</td><td style="width: 28px; text-align: center; font-weight: bold;">I</td><td>Berangkat dari:<br>(Tempat Kedudukan)<br>Ke:<br>Pada Tanggal:</td></tr>';
        foreach (['II', 'III', 'IV'] as $romawi) {
            $rows .= '<tr><td style="width: 28px; text-align: center; font-weight: bold;">'.$romawi.'</td><td>Tiba:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td><td>Berangkat dari:<br>Ke:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td></tr>';
        }

        $rows .= '<tr><td style="width: 28px; text-align: center; font-weight: bold;">V</td><td>Tiba:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td><td>'.$template['pemeriksaan'].'<br><br>'.e($settings['jabatan_penandatangan']).'<br>Provinsi Papua Tengah<div style="height: 52px;"></div><strong><u>'.e($settings['nama_penandatangan']).'</u></strong><br>NIP '.e($settings['nip_penandatangan']).'</td></tr>';

        $rows .= '<tr><td colspan="3" style="font-size: 9.5px; text-align: justify;"><strong>VII. PERHATIAN:</strong> '.$template['perhatian'].'</td></tr>';

        return '<table class="pdf-table">'.$rows.'</table>';
    }

    private function formatTanggalPanjang(mixed $tanggal): string
    {
        if (! $tanggal) {
            return '.......................';
        }

        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $tanggal->format('d').' '.$bulan[(int) $tanggal->format('n')].' '.$tanggal->format('Y');
    }

    private function terbilangRupiah(float $nilai): string
    {
        $angka = (int) round($nilai);
        if ($angka === 0) {
            return 'nol rupiah';
        }

        return preg_replace('/\s+/', ' ', trim($this->terbilang($angka))).' rupiah';
    }

    private function terbilang(int $angka): string
    {
        $satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($angka < 12) {
            return $satuan[$angka];
        }

        if ($angka < 20) {
            return $this->terbilang($angka - 10).' belas';
        }

        if ($angka < 100) {
            return $this->terbilang(intdiv($angka, 10)).' puluh '.$this->terbilang($angka % 10);
        }

        if ($angka < 200) {
            return 'seratus '.$this->terbilang($angka - 100);
        }

        if ($angka < 1000) {
            return $this->terbilang(intdiv($angka, 100)).' ratus '.$this->terbilang($angka % 100);
        }

        if ($angka < 2000) {
            return 'seribu '.$this->terbilang($angka - 1000);
        }

        if ($angka < 1000000) {
            return $this->terbilang(intdiv($angka, 1000)).' ribu '.$this->terbilang($angka % 1000);
        }

        if ($angka < 1000000000) {
            return $this->terbilang(intdiv($angka, 1000000)).' juta '.$this->terbilang($angka % 1000000);
        }

        return $this->terbilang(intdiv($angka, 1000000000)).' miliar '.$this->terbilang($angka % 1000000000);
    }
}
