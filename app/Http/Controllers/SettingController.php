<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\RiwayatPerubahan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private const HTML_TEMPLATE_FIELDS = [
        'teks_pembuka_surat_tugas',
        'teks_perintah_surat_tugas',
        'teks_penutup_surat_tugas',
        'teks_pemeriksaan_sppd',
        'teks_perhatian_sppd',
        'kwitansi_teks_pembayaran',
        'template_surat_tugas',
        'template_sppd',
        'template_kwitansi',
    ];

    public function edit()
    {
        return view('settings.edit', [
            'settings' => SystemSetting::allSettings(),
        ]);
    }

    public function preview(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, ['surat-tugas', 'sppd', 'kwitansi'], true), 404);

        $settings = $this->settingsFromRequest($request);
        $html = match ($jenis) {
            'surat-tugas' => $this->previewSuratTugas($settings),
            'sppd' => $this->previewSppd($settings),
            'kwitansi' => $this->previewKwitansi($settings),
        };

        return Pdf::loadView('pdf.template', [
            'settings' => $settings,
            'html' => $html,
            'fontSize' => $jenis === 'sppd' ? 10 : 12,
        ])->setPaper('legal')->stream('preview-'.$jenis.'.pdf');
    }

    public function update(Request $request)
    {
        $beforeSettings = SystemSetting::allSettings();
        $data = $request->validate([
            'nama_pemerintah' => ['required', 'string', 'max:255'],
            'nama_instansi' => ['required', 'string', 'max:255'],
            'alamat_instansi' => ['required', 'string', 'max:500'],
            'kota_terbit' => ['required', 'string', 'max:100'],
            'kode_instansi' => ['required', 'string', 'max:30'],
            'format_surat_tugas' => ['required', 'string', 'max:255'],
            'format_sppd' => ['required', 'string', 'max:255'],
            'jabatan_penandatangan' => ['required', 'string', 'max:255'],
            'nama_penandatangan' => ['required', 'string', 'max:255'],
            'nip_penandatangan' => ['required', 'string', 'max:100'],
            'jabatan_bendahara' => ['required', 'string', 'max:255'],
            'nama_bendahara' => ['required', 'string', 'max:255'],
            'nip_bendahara' => ['required', 'string', 'max:100'],
            'batas_upload_mb' => ['required', 'integer', 'min:1', 'max:100'],
            'margin_atas_mm' => ['required', 'numeric', 'min:5', 'max:50'],
            'margin_kanan_mm' => ['required', 'numeric', 'min:5', 'max:50'],
            'margin_bawah_mm' => ['required', 'numeric', 'min:5', 'max:50'],
            'margin_kiri_mm' => ['required', 'numeric', 'min:5', 'max:50'],
            'kop_logo_kiri_mm' => ['required', 'numeric', 'min:0', 'max:80'],
            'kop_logo_atas_mm' => ['required', 'numeric', 'min:0', 'max:80'],
            'kop_logo_lebar_mm' => ['required', 'numeric', 'min:8', 'max:60'],
            'kop_font_pemerintah_pt' => ['required', 'numeric', 'min:8', 'max:28'],
            'kop_font_instansi_pt' => ['required', 'numeric', 'min:10', 'max:36'],
            'kop_font_alamat_pt' => ['required', 'numeric', 'min:7', 'max:18'],
            'kop_garis_px' => ['required', 'numeric', 'min:1', 'max:8'],
            'judul_surat_tugas' => ['required', 'string', 'max:255'],
            'teks_pembuka_surat_tugas' => ['required', 'string', 'max:5000'],
            'teks_perintah_surat_tugas' => ['required', 'string', 'max:5000'],
            'teks_penutup_surat_tugas' => ['required', 'string', 'max:5000'],
            'judul_sppd' => ['required', 'string', 'max:255'],
            'teks_pemeriksaan_sppd' => ['required', 'string', 'max:5000'],
            'teks_perhatian_sppd' => ['required', 'string', 'max:7000'],
            'judul_kwitansi' => ['required', 'string', 'max:255'],
            'kwitansi_terima_dari' => ['required', 'string', 'max:255'],
            'kwitansi_teks_pembayaran' => ['required', 'string', 'max:5000'],
            'template_surat_tugas' => ['required', 'string', 'max:20000'],
            'template_sppd' => ['required', 'string', 'max:25000'],
            'template_kwitansi' => ['required', 'string', 'max:20000'],
            'logo_instansi' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'kop_surat_jadi' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:4096'],
        ]);

        foreach (self::HTML_TEMPLATE_FIELDS as $field) {
            $data[$field] = $this->sanitizeTemplateHtml($data[$field]);
        }

        if ($request->hasFile('logo_instansi')) {
            $oldLogo = SystemSetting::value('logo_instansi');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $data['logo_instansi'] = $request->file('logo_instansi')->store('logos', 'public');
        } else {
            unset($data['logo_instansi']);
        }

        if ($request->hasFile('kop_surat_jadi')) {
            $oldKop = SystemSetting::value('kop_surat_jadi');
            if ($oldKop) {
                Storage::disk('public')->delete($oldKop);
            }

            $data['kop_surat_jadi'] = $request->file('kop_surat_jadi')->store('kop-surat', 'public');
        } else {
            unset($data['kop_surat_jadi']);
        }

        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => is_numeric($value) ? 'number' : 'string']
            );
        }

        $tracked = array_intersect_key($data, array_flip(self::HTML_TEMPLATE_FIELDS));
        if ($tracked !== []) {
            RiwayatPerubahan::catat('template_dokumen', 'ubah', 'Mengubah template atau format dokumen', null, array_intersect_key($beforeSettings, $tracked), $tracked);
        }
        RiwayatPerubahan::catat('pengaturan', 'ubah', 'Mengubah pengaturan sistem', null, $beforeSettings, SystemSetting::allSettings());

        return redirect()->route('settings.edit')->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    private function settingsFromRequest(Request $request): array
    {
        $settings = SystemSetting::allSettings();
        foreach ($settings as $key => $value) {
            if (! $request->has($key)) {
                continue;
            }

            $settings[$key] = in_array($key, self::HTML_TEMPLATE_FIELDS, true)
                ? $this->sanitizeTemplateHtml((string) $request->input($key))
                : (string) $request->input($key);
        }

        return $settings;
    }

    private function previewSuratTugas(array $settings): string
    {
        return strtr($this->replaceCommonPlaceholders($settings['template_surat_tugas'], $settings), [
            '{kop_surat}' => $this->kopSuratHtml($settings),
            '{judul_surat_tugas}' => e($settings['judul_surat_tugas']),
            '{nomor_surat}' => '094/435/SPT/MRP-PPT/2026',
            '{tanggal_surat}' => now()->format('d/m/Y'),
            '{maksud}' => 'Melaksanakan perjalanan dinas dalam rangka koordinasi kegiatan kelembagaan.',
            '{tujuan}' => 'Timika',
            '{tempat_berangkat}' => 'Nabire',
            '{tanggal_berangkat}' => now()->format('d/m/Y'),
            '{tanggal_kembali}' => now()->addDays(3)->format('d/m/Y'),
            '{nama_pegawai}' => 'BRIAN ARDY MARANDOF',
            '{nip}' => '19921215 202506 1 002',
            '{jabatan_pegawai}' => 'PELAKSANA',
            '{unit_kerja}' => 'Sekretariat Majelis Rakyat Papua',
            '{teks_pembuka_surat_tugas}' => $settings['teks_pembuka_surat_tugas'],
            '{teks_perintah_surat_tugas}' => $settings['teks_perintah_surat_tugas'],
            '{teks_penutup_surat_tugas}' => $settings['teks_penutup_surat_tugas'],
            '{tabel_pegawai}' => $this->previewTabelPegawai(),
            '{qr_validasi}' => $this->previewQrHtml(),
            '{tanda_tangan_penandatangan}' => $this->tandaTanganHtml($settings),
        ]);
    }

    private function previewSppd(array $settings): string
    {
        return strtr($this->replaceCommonPlaceholders($settings['template_sppd'], $settings), [
            '{kop_surat}' => $this->kopSuratHtml($settings),
            '{judul_sppd}' => e($settings['judul_sppd']),
            '{nomor_sppd}' => '094/435/SPPD/MRP-PPT/2026',
            '{tanggal_sppd}' => now()->format('d/m/Y'),
            '{maksud}' => 'Melaksanakan perjalanan dinas dalam rangka koordinasi kegiatan kelembagaan.',
            '{tujuan}' => 'Timika',
            '{tempat_berangkat}' => 'Nabire',
            '{tanggal_berangkat}' => now()->format('d/m/Y'),
            '{tanggal_kembali}' => now()->addDays(3)->format('d/m/Y'),
            '{lama_penugasan}' => '4 hari',
            '{alat_angkut}' => 'Pesawat',
            '{nama_pegawai}' => 'BRIAN ARDY MARANDOF',
            '{nip}' => '19921215 202506 1 002',
            '{jabatan_pegawai}' => 'PELAKSANA',
            '{unit_kerja}' => 'Sekretariat Majelis Rakyat Papua',
            '{teks_pemeriksaan_sppd}' => $settings['teks_pemeriksaan_sppd'],
            '{teks_perhatian_sppd}' => $settings['teks_perhatian_sppd'],
            '{tanda_tangan_penandatangan_atas}' => $this->tandaTanganHtml($settings, true),
            '{tabel_sppd}' => $this->previewTabelSppd($settings),
            '{catatan_perjalanan}' => $this->previewCatatanPerjalanan($settings),
        ]);
    }

    private function previewKwitansi(array $settings): string
    {
        return strtr($this->replaceCommonPlaceholders($settings['template_kwitansi'], $settings), [
            '{kop_surat}' => $this->kopSuratHtml($settings),
            '{kwitansi_terima_dari}' => e($settings['kwitansi_terima_dari']),
            '{jumlah_uang}' => '9.820.000',
            '{terbilang}' => 'Sembilan Juta Delapan Ratus Dua Puluh Ribu Rupiah',
            '{teks_pembayaran_kwitansi}' => strtr($settings['kwitansi_teks_pembayaran'], [
                '{tujuan}' => 'Timika',
                '{nomor_sppd}' => '094/435/SPPD/MRP-PPT/2026',
                '{tanggal_sppd}' => now()->format('d/m/Y'),
            ]),
            '{nomor_sppd}' => '094/435/SPPD/MRP-PPT/2026',
            '{tanggal_sppd}' => now()->format('d/m/Y'),
            '{maksud}' => 'Melaksanakan perjalanan dinas dalam rangka koordinasi kegiatan kelembagaan.',
            '{tujuan}' => 'Timika',
            '{tempat_berangkat}' => 'Nabire',
            '{tanggal_berangkat}' => now()->format('d/m/Y'),
            '{tanggal_kembali}' => now()->addDays(3)->format('d/m/Y'),
            '{lama_penugasan}' => '4 hari',
            '{alat_angkut}' => 'Pesawat',
            '{nama_pegawai}' => 'BRIAN ARDY MARANDOF',
            '{nama_pegawai_upper}' => 'BRIAN ARDY MARANDOF',
            '{nip}' => '19921215 202506 1 002',
            '{jabatan_pegawai}' => 'PELAKSANA',
            '{jabatan_pegawai_upper}' => 'PELAKSANA',
            '{unit_kerja}' => 'Sekretariat Majelis Rakyat Papua',
            '{biaya_tiket_pergi}' => '1.200.000,00',
            '{biaya_tiket_pulang}' => '1.200.000,00',
            '{formula_penginapan}' => '( Rp 1.000.000,00 x 4 Hari )',
            '{biaya_penginapan}' => '4.000.000,00',
            '{formula_lumsum}' => '( Rp 580.000,00 x 4 Hari )',
            '{biaya_lumsum}' => '2.320.000,00',
            '{biaya_taxi}' => '1.100.000,00',
            '{formula_representatif}' => '( Rp - x 4 Hari )',
            '{biaya_representatif}' => '-',
            '{nilai_total}' => '9.820.000,00',
            '{tanggal_kwitansi_panjang}' => $this->formatTanggalPanjang(now()),
        ]);
    }

    private function replaceCommonPlaceholders(string $html, array $settings): string
    {
        return strtr($html, [
            '{nama_pemerintah}' => e($settings['nama_pemerintah']),
            '{nama_instansi}' => e($settings['nama_instansi']),
            '{alamat_instansi}' => e($settings['alamat_instansi']),
            '{kota_terbit}' => e($settings['kota_terbit']),
            '{kode_instansi}' => e($settings['kode_instansi']),
            '{jabatan_penandatangan}' => e($settings['jabatan_penandatangan']),
            '{nama_penandatangan}' => e($settings['nama_penandatangan']),
            '{nip_penandatangan}' => e($settings['nip_penandatangan']),
            '{jabatan_bendahara}' => e($settings['jabatan_bendahara']),
            '{nama_bendahara}' => e($settings['nama_bendahara']),
            '{nip_bendahara}' => e($settings['nip_bendahara']),
        ]);
    }

    private function kopSuratHtml(array $settings): string
    {
        $kopDataUri = $this->storageImageDataUri($settings['kop_surat_jadi'] ?? null);
        if ($kopDataUri) {
            return '<div style="margin-bottom: 20px;"><img src="'.$kopDataUri.'" alt="Kop surat" style="width: 100%; height: auto;"></div>';
        }

        $logoDataUri = $this->storageImageDataUri($settings['logo_instansi'] ?? null);
        $logo = $logoDataUri ? '<img src="'.$logoDataUri.'" alt="Logo">' : 'LOGO';

        return '<div class="kop"><div class="logo">'.$logo.'</div><div class="prov">'.e($settings['nama_pemerintah']).'</div><div class="instansi">'.e($settings['nama_instansi']).'</div><div class="alamat">'.e($settings['alamat_instansi']).'</div></div>';
    }

    private function storageImageDataUri(?string $path): ?string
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

    private function tandaTanganHtml(array $settings, bool $top = false): string
    {
        $margin = $top ? 'margin-bottom: 8px;' : '';

        return '<div class="sign-box" style="'.$margin.'"><table style="width: 100%; border-collapse: collapse;"><tr><td style="width: 118px;">Dikeluarkan di</td><td style="width: 10px; text-align: center;">:</td><td>'.e($settings['kota_terbit']).'</td></tr><tr><td>Tanggal</td><td style="text-align: center;">:</td><td>'.$this->formatTanggalPanjang(now()).'</td></tr></table><div>'.e($settings['jabatan_penandatangan']).'</div><div>PROVINSI PAPUA TENGAH</div><div class="sign-space"></div><div><strong><u>'.e($settings['nama_penandatangan']).'</u></strong></div><div>NIP '.e($settings['nip_penandatangan']).'</div></div>';
    }

    private function previewQrHtml(): string
    {
        return '<div class="qr-box"><div style="width: 72px; height: 72px; border: 1px solid #333; text-align: center; line-height: 72px;">QR</div><div>Scan untuk validasi dokumen.</div></div>';
    }

    private function previewTabelPegawai(): string
    {
        return '<table class="pdf-table" style="margin: 12px 0 18px;"><thead><tr><th style="width: 5%;">No</th><th>Nama</th><th style="width: 21%;">NIP</th><th style="width: 22%;">Jabatan</th><th style="width: 18%;">Pangkat/Gol.</th></tr></thead><tbody><tr><td style="text-align: center;">1</td><td>BRIAN ARDY MARANDOF</td><td>19921215 202506 1 002</td><td>PELAKSANA</td><td>Penata Muda / III/a</td></tr></tbody></table>';
    }

    private function previewTabelSppd(array $settings): string
    {
        return '<table class="pdf-table"><tr><td style="width: 28px; text-align: center;">1</td><td style="width: 260px;">Pejabat Berwenang yang memberi perintah</td><td>'.e($settings['jabatan_penandatangan']).'</td></tr>'
            .'<tr><td style="text-align: center;">2</td><td>Nama<br>NIP</td><td>BRIAN ARDY MARANDOF<br>19921215 202506 1 002</td></tr>'
            .'<tr><td style="text-align: center;">3</td><td>a. Pangkat dan Golongan ruang gaji Menurut PP No. 8 Tahun 2009<br>b. Jabatan / Instansi<br>c. Tingkat Biaya Perjalanan Dinas</td><td>Penata Muda / III/a<br>PELAKSANA / '.e($settings['nama_instansi']).'<br>-</td></tr>'
            .'<tr><td style="text-align: center;">4</td><td>Maksud Perjalanan Dinas</td><td>Melaksanakan perjalanan dinas dalam rangka koordinasi kegiatan kelembagaan.</td></tr>'
            .'<tr><td style="text-align: center;">5</td><td>Alat Angkut yang dipergunakan</td><td>Pesawat</td></tr>'
            .'<tr><td style="text-align: center;">6</td><td>a. Tempat Berangkat<br>b. Tempat Tujuan</td><td>Nabire<br>Timika</td></tr>'
            .'<tr><td style="text-align: center;">7</td><td>a. Lamanya Perjalanan Dinas<br>b. Tanggal Berangkat<br>c. Tanggal Harus Kembali/tiba di tempat</td><td>4 hari<br>'.$this->formatTanggalPanjang(now()).'<br>'.$this->formatTanggalPanjang(now()->addDays(3)).'</td></tr>'
            .'<tr><td style="text-align: center;">8</td><td>Pengikut : Nama</td><td><table><tr><td style="width: 50%;">Tanggal Lahir</td><td>Keterangan</td></tr><tr><td style="height: 22px;">&nbsp;</td><td>&nbsp;</td></tr></table></td></tr>'
            .'<tr><td style="text-align: center;">9</td><td>Pemberian Anggaran<br>a. Instansi<br>b. Mata Anggaran</td><td>'.e($settings['nama_instansi']).'<br>APBD</td></tr>'
            .'<tr><td style="text-align: center;">10</td><td>Keterangan lain-lain</td><td>-</td></tr></table>';
    }

    private function previewCatatanPerjalanan(array $settings): string
    {
        $rows = '<tr><td style="width: 50%;">&nbsp;</td><td style="width: 28px; text-align: center; font-weight: bold;">I</td><td>Berangkat dari:<br>(Tempat Kedudukan)<br>Ke:<br>Pada Tanggal:</td></tr>';
        foreach (['II', 'III', 'IV'] as $romawi) {
            $rows .= '<tr><td style="width: 28px; text-align: center; font-weight: bold;">'.$romawi.'</td><td>Tiba:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td><td>Berangkat dari:<br>Ke:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td></tr>';
        }

        $rows .= '<tr><td style="width: 28px; text-align: center; font-weight: bold;">V</td><td>Tiba:<br>Pada Tanggal:<br>Kepala:<div style="height: 52px;"></div>(..................................................)<br>NIP.</td><td>'.$settings['teks_pemeriksaan_sppd'].'<br><br>'.e($settings['jabatan_penandatangan']).'<br>Provinsi Papua Tengah<div style="height: 52px;"></div><strong><u>'.e($settings['nama_penandatangan']).'</u></strong><br>NIP '.e($settings['nip_penandatangan']).'</td></tr>';
        $rows .= '<tr><td colspan="3" style="font-size: 9.5px; text-align: justify;"><strong>VII. PERHATIAN:</strong> '.$settings['teks_perhatian_sppd'].'</td></tr>';

        return '<table class="pdf-table">'.$rows.'</table>';
    }

    private function formatTanggalPanjang(mixed $tanggal): string
    {
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $tanggal->format('d').' '.$bulan[(int) $tanggal->format('n')].' '.$tanggal->format('Y');
    }

    private function sanitizeTemplateHtml(string $html): string
    {
        $html = trim(strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><div><span><table><thead><tbody><tr><td><th><h1><h2><h3><h4><hr>'));

        $html = preg_replace_callback('/<([a-z0-9]+)([^>]*)>/i', function (array $match): string {
            $tag = strtolower($match[1]);
            $attributes = $match[2] ?? '';
            $cleanAttributes = '';

            if (preg_match('/\sstyle=(["\'])(.*?)\1/i', $attributes, $styleMatch)
                && $style = $this->cleanStyle($styleMatch[2])) {
                $cleanAttributes .= ' style="'.$style.'"';
            }

            foreach (['colspan', 'rowspan'] as $attribute) {
                if (preg_match('/\s'.$attribute.'=(["\']?)(\d{1,2})\1/i', $attributes, $attributeMatch)) {
                    $cleanAttributes .= ' '.$attribute.'="'.(int) $attributeMatch[2].'"';
                }
            }

            return '<'.$tag.$cleanAttributes.'>';
        }, $html);

        return preg_replace('/\s+/', ' ', $html) ?: '';
    }

    private function cleanStyle(string $style): string
    {
        $allowed = [
            'border',
            'border-bottom',
            'border-collapse',
            'border-left',
            'border-right',
            'border-top',
            'font-size',
            'font-weight',
            'height',
            'line-height',
            'margin',
            'margin-bottom',
            'margin-left',
            'margin-right',
            'margin-top',
            'padding',
            'padding-bottom',
            'padding-left',
            'padding-right',
            'padding-top',
            'text-align',
            'text-decoration',
            'vertical-align',
            'width',
        ];

        $clean = [];
        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = array_map('trim', explode(':', $declaration, 2));
            $property = strtolower($property);
            $value = preg_replace('/[^#%,.()\w\s-]/', '', $value);

            if (in_array($property, $allowed, true) && ! preg_match('/expression|javascript|url/i', $value)) {
                $clean[] = $property.': '.$value;
            }
        }

        return implode('; ', $clean);
    }
}
